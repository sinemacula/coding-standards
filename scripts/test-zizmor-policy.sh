#!/usr/bin/env bash

set -euo pipefail

if ! command -v qlty >/dev/null 2>&1; then
    echo "The Qlty CLI is required: https://docs.qlty.sh/cli/quickstart" >&2
    exit 1
fi

repository_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

# TMPDIR is often unset; without a fallback mktemp targets the filesystem root.
zizmor_consumer_dir="$(mktemp -d "${TMPDIR:-/tmp}/coding-standards-zizmor.XXXXXX")"

cleanup() {
    rm -rf -- "${zizmor_consumer_dir}"
}

trap cleanup EXIT

mkdir -p "${zizmor_consumer_dir}/.qlty" "${zizmor_consumer_dir}/.github/workflows"
sed "s|__SOURCE_DIRECTORY__|${repository_root}|g" \
    "${repository_root}/tests/zizmor-consumer/qlty.toml.template" \
    > "${zizmor_consumer_dir}/.qlty/qlty.toml"
cp "${repository_root}/tests/zizmor-consumer/Fixtures/audit.yml.fixture" \
    "${zizmor_consumer_dir}/.github/workflows/audit.yml"
mkdir -p "${zizmor_consumer_dir}/.github/actions/audit"
cp "${repository_root}/tests/zizmor-consumer/Fixtures/action.yml.fixture" \
    "${zizmor_consumer_dir}/.github/actions/audit/action.yml"

git -C "${zizmor_consumer_dir}" init --quiet --initial-branch=master

cd "${zizmor_consumer_dir}"

set +e
scan_output="$(qlty check --all --no-cache --filter=zizmor 2>&1)"
set -e

# Keeps the findings Qlty lists under one file, up to the blank line after them.
select_file() {
    findings="$(awk -v file="$1:" 'index($0, file) == 1 { found = 1; next } NF == 0 { found = 0 } found' <<< "${scan_output}")"
}

fail() {
    echo "$1"
    echo "${scan_output}"
    exit 1
}

expect_reported() {
    if ! grep -Eq "^ +$1:[0-9]+ .*zizmor/$2" <<< "${findings}"; then
        fail "Expected zizmor to report $2 on line $1."
    fi
}

expect_silent() {
    if grep -Eq "^ +$1:[0-9]+ .*zizmor/" <<< "${findings}"; then
        fail "Expected zizmor to report nothing on line $1."
    fi
}

# In both fixtures a third-party tag and an injected expression must still be
# reported, or a green run would prove nothing. The shared policy lets GitHub's
# and this organization's actions keep a tag, and turns off the checkout
# credential audit.

# Lines 13 to 16 are the checkout, the organization action, the third-party
# action and the injected run step; lines 19 and 22 call the organization's and
# a third party's reusable workflows.
select_file .github/workflows/audit.yml
expect_reported 15 unpinned-uses
expect_reported 16 template-injection
expect_reported 22 unpinned-uses
expect_silent 13
expect_silent 14
expect_silent 19

# Lines 12 to 16 are the same four steps in a composite action.
select_file .github/actions/audit/action.yml
expect_reported 14 unpinned-uses
expect_reported 16 template-injection
expect_silent 12
expect_silent 13
