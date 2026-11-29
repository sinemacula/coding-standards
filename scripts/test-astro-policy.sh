#!/usr/bin/env bash

set -euo pipefail

if ! command -v qlty >/dev/null 2>&1; then
    echo "The Qlty CLI is required: https://docs.qlty.sh/cli/quickstart" >&2
    exit 1
fi

repository_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
fixtures="${repository_root}/tests/astro-consumer/Fixtures"

# TMPDIR is often unset; without a fallback mktemp targets the filesystem root.
astro_consumer_dir="$(mktemp -d "${TMPDIR:-/tmp}/coding-standards-astro.XXXXXX")"
typecheck_dir="$(mktemp -d "${TMPDIR:-/tmp}/coding-standards-astro-check.XXXXXX")"

cleanup() {
    rm -rf -- "${astro_consumer_dir}" "${typecheck_dir}"
}

trap cleanup EXIT

# The consumer's configs are the README's examples verbatim, so the docs cannot
# drift from what this proves.
documented() {
    awk -v heading="$1" -v fence="$2" '
        index($0, heading) == 1 { found = 1; next }
        found && $0 == fence { inside = 1; next }
        inside && /^```$/ { exit }
        inside { print }
    ' "${repository_root}/README.md"
}

documented_config="$(documented 'With the Astro layer, add its packages' '```toml')"
documented_biome="$(documented 'Then create `.qlty/configs/biome.json`' '```json')"
documented_tsconfig="$(documented 'Type checking stays with `astro check`' '```json')"

if [[ -z ${documented_config} || -z ${documented_biome} || -z ${documented_tsconfig} ]]; then
    echo "Expected the README to document the Qlty, Biome and tsconfig configs for an Astro consumer."
    exit 1
fi

mkdir -p "${astro_consumer_dir}/.qlty/configs" \
    "${astro_consumer_dir}/src/components" \
    "${astro_consumer_dir}/src/pages/products" \
    "${astro_consumer_dir}/src/styles"
sed "s|__SOURCE_DIRECTORY__|${repository_root}|g" \
    "${repository_root}/tests/astro-consumer/qlty.toml.template" \
    > "${astro_consumer_dir}/.qlty/qlty.toml"
printf '\n%s\n' "${documented_config}" >> "${astro_consumer_dir}/.qlty/qlty.toml"

# qlty keys its tool sandbox on the package file, so a content-addressed tarball
# stops a local rerun from linting with a stale copy of this package.
packed="$(cd "${repository_root}" && npm pack --silent --pack-destination "${astro_consumer_dir}")"
tarball="coding-standards-$(shasum -a 256 "${astro_consumer_dir}/${packed}" | cut -c1-12).tgz"
mv "${astro_consumer_dir}/${packed}" "${astro_consumer_dir}/${tarball}"

sed "s|__PACKAGE_TARBALL__|${tarball}|" "${fixtures}/package.json.fixture" > "${astro_consumer_dir}/package.json"
cp "${fixtures}/eslint.config.mjs.fixture" "${astro_consumer_dir}/.qlty/configs/eslint.config.mjs"
cp "${fixtures}/tsconfig.json.fixture" "${astro_consumer_dir}/tsconfig.json"
printf '%s\n' "${documented_biome}" > "${astro_consumer_dir}/.qlty/configs/biome.json"
cp "${fixtures}/ProductCard.astro.fixture" "${astro_consumer_dir}/src/components/ProductCard.astro"
cp "${fixtures}/Logo.astro.fixture" "${astro_consumer_dir}/src/components/Logo.astro"
cp "${fixtures}/route.astro.fixture" "${astro_consumer_dir}/src/pages/products/[code].astro"
cp "${fixtures}/route.astro.fixture" "${astro_consumer_dir}/src/pages/AboutUs.astro"
cp "${fixtures}/modern.css.fixture" "${astro_consumer_dir}/src/styles/modern.css"
cp "${fixtures}/quotes.css.fixture" "${astro_consumer_dir}/src/styles/quotes.css"

git -C "${astro_consumer_dir}" init --quiet --initial-branch=master

cd "${astro_consumer_dir}"

scan() {
    set +e
    scan_output="$(qlty check --all --no-cache --filter="$1" 2>&1)"
    set -e
}

fail() {
    echo "$1"
    echo "${scan_output}"
    exit 1
}

scan eslint

for rule in jsx-a11y/alt-text no-conflict-set-directives; do
    if [[ ${scan_output} != *"eslint:astro/${rule}"* ]]; then
        fail "Expected the Astro layer to report astro/${rule}."
    fi
done

# Under the type-aware layer, a component's script is linted, not dropped.
if [[ ${scan_output} != *"eslint:curly"* ]]; then
    fail "Expected the house rules to lint a component's script."
fi

if [[ ${scan_output} == *"eslint:@sinemacula/require-copyright"* ]]; then
    fail "Expected a component's script to need no file header."
fi

if [[ ${scan_output} != *"src/pages/AboutUs.astro"* ]]; then
    fail "Expected the Astro layer to reject a PascalCase page filename."
fi

for clean in src/components/ProductCard.astro "src/pages/products/[code].astro"; do
    if [[ ${scan_output} == *"${clean}"* ]]; then
        fail "Expected ${clean} to pass the Astro layer."
    fi
done

scan biome

if [[ ${scan_output} != *"src/styles/quotes.css"* ]]; then
    fail "Expected Biome to require single-quoted CSS strings."
fi

if [[ ${scan_output} == *"src/styles/modern.css"* ]]; then
    fail "Expected modern CSS to pass the shared Biome config."
fi

# The type check needs Astro itself, so it runs in a consumer of its own.
mkdir -p "${typecheck_dir}/src/components"
cp "${astro_consumer_dir}/${tarball}" "${typecheck_dir}/${tarball}"
sed "s|__PACKAGE_TARBALL__|${tarball}|" "${fixtures}/typecheck.package.json.fixture" > "${typecheck_dir}/package.json"
printf '%s\n' "${documented_tsconfig}" > "${typecheck_dir}/tsconfig.json"
cp "${fixtures}/Unchecked.astro.fixture" "${typecheck_dir}/src/components/Unchecked.astro"

cd "${typecheck_dir}"
npm install --silent --no-audit --no-fund

set +e
scan_output="$(npx --no-install astro check 2>&1)"
check_status=$?
set -e

# Astro's strict preset alone accepts an unchecked index; one error proves the
# shared base applies over it and nothing else in the config breaks.
if [[ ${check_status} -eq 0 || ${scan_output} != *"ts(2322)"* || ${scan_output} != *"- 1 error"* ]]; then
    fail "Expected astro check to apply the shared strictness over Astro's preset."
fi
