# Changelog

## [1.33.1](https://github.com/sinemacula/coding-standards/compare/v1.33.0...v1.33.1) (2026-12-30)


### Bug Fixes

* **zizmor:** check composite actions as well as workflows ([#234](https://github.com/sinemacula/coding-standards/issues/234)) ([da1a00e](https://github.com/sinemacula/coding-standards/commit/da1a00e51655143ecb486d93510bcd0b5e163639))

## [1.33.0](https://github.com/sinemacula/coding-standards/compare/v1.32.1...v1.33.0) (2026-12-29)


### Features

* **phpcs:** require a blank line above a comment ([#231](https://github.com/sinemacula/coding-standards/issues/231)) ([641a0cf](https://github.com/sinemacula/coding-standards/commit/641a0cffe3577957bdd8bf00f05b9fd9043ec236))

## [1.32.1](https://github.com/sinemacula/coding-standards/compare/v1.32.0...v1.32.1) (2026-12-08)


### Bug Fixes

* **deps:** move the dev toolchain off the minimatch and cross-spawn advisories ([#228](https://github.com/sinemacula/coding-standards/issues/228)) ([0b703bc](https://github.com/sinemacula/coding-standards/commit/0b703bcb19854be2dda855e1be7f2d03adff0fde))
* let a class declaration wrap once it would overflow the line limit ([#227](https://github.com/sinemacula/coding-standards/issues/227)) ([6c16157](https://github.com/sinemacula/coding-standards/commit/6c161574d673630f0a50ac6e23a930ad15edf9ca))

## [1.32.0](https://github.com/sinemacula/coding-standards/compare/v1.31.3...v1.32.0) (2026-11-30)


### Features

* add an Astro layer and CSS settings for Astro repositories ([#223](https://github.com/sinemacula/coding-standards/issues/223)) ([9b59122](https://github.com/sinemacula/coding-standards/commit/9b59122122b78ccb5d8c31c0b7a85abd9ab8c33c))


### Bug Fixes

* **deps:** move the dev toolchain off the minimatch globparts advisory ([#225](https://github.com/sinemacula/coding-standards/issues/225)) ([abe5dd2](https://github.com/sinemacula/coding-standards/commit/abe5dd27c5843848b2e9daed856a9556ed224aff))

## [1.31.3](https://github.com/sinemacula/coding-standards/compare/v1.31.2...v1.31.3) (2026-11-23)


### Bug Fixes

* raise the shared PHPStan pin to 2.3.7 ([#220](https://github.com/sinemacula/coding-standards/issues/220)) ([ed4a8ca](https://github.com/sinemacula/coding-standards/commit/ed4a8ca755da6d5643c436b0c27d244236986a57))

## [1.31.2](https://github.com/sinemacula/coding-standards/compare/v1.31.1...v1.31.2) (2026-11-18)


### Bug Fixes

* accept consecutive capitals in identifiers ([#217](https://github.com/sinemacula/coding-standards/issues/217)) ([6802c0c](https://github.com/sinemacula/coding-standards/commit/6802c0c52f61ff835ea16a6d33701a73177870d9))

## [1.31.1](https://github.com/sinemacula/coding-standards/compare/v1.31.0...v1.31.1) (2026-11-17)


### Bug Fixes

* route .vue files to ESLint under qlty when the Vue layer is enabled ([#215](https://github.com/sinemacula/coding-standards/issues/215)) ([225ace7](https://github.com/sinemacula/coding-standards/commit/225ace730dd2f011d37431979e7cf750032fee9d))

## [1.31.0](https://github.com/sinemacula/coding-standards/compare/v1.30.2...v1.31.0) (2026-11-17)


### Features

* require PascalCase Vue component filenames ([#212](https://github.com/sinemacula/coding-standards/issues/212)) ([e356844](https://github.com/sinemacula/coding-standards/commit/e35684406337161c2a5a5e92ca79de0b74dae32b))


### Bug Fixes

* pin zizmor 1.32.0 so local runs match qlty Cloud ([#214](https://github.com/sinemacula/coding-standards/issues/214)) ([1925e5e](https://github.com/sinemacula/coding-standards/commit/1925e5ed89f22821e4e5e7274cfe25e808d2c569))

## [1.30.2](https://github.com/sinemacula/coding-standards/compare/v1.30.1...v1.30.2) (2026-11-17)


### Bug Fixes

* stop the shared Knip config colliding with a project's own ([6810385](https://github.com/sinemacula/coding-standards/commit/681038580a4cc9043d3f2383cd47d53d565ef7a2))

## [1.30.1](https://github.com/sinemacula/coding-standards/compare/v1.30.0...v1.30.1) (2026-11-16)


### Bug Fixes

* make Biome load the project config under qlty ([9bc07be](https://github.com/sinemacula/coding-standards/commit/9bc07bef4f3f8bd1c0f4c63b7ed969438c9226a9))

## [1.30.0](https://github.com/sinemacula/coding-standards/compare/v1.29.0...v1.30.0) (2026-11-10)


### Features

* pin PHPStan in the shared qlty source, and raise PHP CS Fixer to 3.95.30 ([#202](https://github.com/sinemacula/coding-standards/issues/202)) ([28f2086](https://github.com/sinemacula/coding-standards/commit/28f2086a317b58a9457f1994895b73744fb3d6f2))

## [1.29.0](https://github.com/sinemacula/coding-standards/compare/v1.28.0...v1.29.0) (2026-11-07)


### Features

* accept [@param](https://github.com/param) types that span lines ([#194](https://github.com/sinemacula/coding-standards/issues/194)) ([ee8f9e7](https://github.com/sinemacula/coding-standards/commit/ee8f9e7e8deebdb4a1cdaaa0d76a4580b2166f1f))
* add class-suffix and interface-property exemptions to two sniffs ([#190](https://github.com/sinemacula/coding-standards/issues/190)) ([4a70528](https://github.com/sinemacula/coding-standards/commit/4a705283c345636fe0009364d7a8412deb82ef9b))
* exempt listed properties in a class extending a named parent ([#193](https://github.com/sinemacula/coding-standards/issues/193)) ([fbd2f6d](https://github.com/sinemacula/coding-standards/commit/fbd2f6dac009e66a31074b795f49b2ff0fd3039e))
* replace the core throw tag sniff with SineMacula.Commenting.RequireThrowsTag, which accepts a tag for an exception a callee propagates ([fa40ec1](https://github.com/sinemacula/coding-standards/commit/fa40ec1fe8d7b7c9aa1018e4fb4b415afccb21e5))
* report arguments whose type strict types would reject ([#188](https://github.com/sinemacula/coding-standards/issues/188)) ([e0d456c](https://github.com/sinemacula/coding-standards/commit/e0d456c99d583a2253bae292b716b05e2bc11913))
* require bare [@param](https://github.com/param) and [@throws](https://github.com/throws) tags with SineMacula.Commenting.DisallowTagDescription, autofixable ([fa40ec1](https://github.com/sinemacula/coding-standards/commit/fa40ec1fe8d7b7c9aa1018e4fb4b415afccb21e5))
* run the shared qlty source on PHP 8.5, and drop the Symfony &lt; 8 pins ([#200](https://github.com/sinemacula/coding-standards/issues/200)) ([d262e5b](https://github.com/sinemacula/coding-standards/commit/d262e5bfb51cf88debf0e9aaa7978fd787291144))


### Bug Fixes

* accept rotate as a command verb in SineMacula.NamingConventions.BooleanMethodName ([503a22c](https://github.com/sinemacula/coding-standards/commit/503a22c61f9565468f4cbf6a14ca61662bcec160))
* align comment wrapping and boolean naming rules with the PHP sniffs ([7137812](https://github.com/sinemacula/coding-standards/commit/71378121d2d34e4a5913fbb91103a51789e1cb9c))
* drop radarlint's function naming rule php:S100 from the shared source ([fa40ec1](https://github.com/sinemacula/coding-standards/commit/fa40ec1fe8d7b7c9aa1018e4fb4b415afccb21e5))
* drop radarlint's unused private method (php:S1144) and unused parameter (php:S1172) rules from the shared source ([503a22c](https://github.com/sinemacula/coding-standards/commit/503a22c61f9565468f4cbf6a14ca61662bcec160))
* exempt a method carrying an Override attribute from SineMacula.NamingConventions.BooleanMethodName ([503a22c](https://github.com/sinemacula/coding-standards/commit/503a22c61f9565468f4cbf6a14ca61662bcec160))
* exempt an Override attribute beside a comment from SineMacula.NamingConventions.BooleanMethodName ([87c7de4](https://github.com/sinemacula/coding-standards/commit/87c7de4c7ff223581db39d75a9ad73e4e8ad5067))
* ignore a throw inside an arrow function in SineMacula.Commenting.RequireThrowsTag ([503a22c](https://github.com/sinemacula/coding-standards/commit/503a22c61f9565468f4cbf6a14ca61662bcec160))
* keep a // line ending in a dash or a conjunction in the paragraph below it in SineMacula.Commenting.CommentLineLength ([87c7de4](https://github.com/sinemacula/coding-standards/commit/87c7de4c7ff223581db39d75a9ad73e4e8ad5067))
* keep the assignment a [@var](https://github.com/var) tag names by turning off php-cs-fixer's return_assignment ([fa40ec1](https://github.com/sinemacula/coding-standards/commit/fa40ec1fe8d7b7c9aa1018e4fb4b415afccb21e5))
* lower the Squiz.PHP.CommentedOutCode threshold to 44% so a short commented-out assignment still warns ([87c7de4](https://github.com/sinemacula/coding-standards/commit/87c7de4c7ff223581db39d75a9ad73e4e8ad5067))
* match RequireReadonlyPublicProperty's ignored parent classes on their short name, ignoring case ([260eb84](https://github.com/sinemacula/coding-standards/commit/260eb847182a7c7e3f4c27d9b8e8981fe0afd445))
* raise the Squiz.PHP.CommentedOutCode threshold to 45% so a label with its limits reads as prose ([503a22c](https://github.com/sinemacula/coding-standards/commit/503a22c61f9565468f4cbf6a14ca61662bcec160))
* start a new paragraph in SineMacula.Commenting.CommentLineLength at a capitalised // line that follows a finished one ([503a22c](https://github.com/sinemacula/coding-standards/commit/503a22c61f9565468f4cbf6a14ca61662bcec160))
* stop reporting a best-effort catch of Throwable as dead ([fe94c5e](https://github.com/sinemacula/coding-standards/commit/fe94c5e0dc3278f0928b8fbe3c736c922bbb1720))

## [1.28.0](https://github.com/sinemacula/coding-standards/compare/v1.27.1...v1.28.0) (2026-11-02)


### Features

* flag a null coalesce whose fallback a concatenation makes unreachable ([#184](https://github.com/sinemacula/coding-standards/issues/184)) ([92c0912](https://github.com/sinemacula/coding-standards/commit/92c091251af92fd2ca4b2871b5b042874917ec36))

## [1.27.1](https://github.com/sinemacula/coding-standards/compare/v1.27.0...v1.27.1) (2026-10-19)


### Bug Fixes

* accept the ubuntu-26.04 runner label in actionlint ([#179](https://github.com/sinemacula/coding-standards/issues/179)) ([418ab92](https://github.com/sinemacula/coding-standards/commit/418ab92efa52d331a8d604c57b7fa1b6446bd5f3))

## [1.27.0](https://github.com/sinemacula/coding-standards/compare/v1.26.0...v1.27.0) (2026-10-17)


### Features

* add the shared Terraform policy ([#175](https://github.com/sinemacula/coding-standards/issues/175)) ([e7252fa](https://github.com/sinemacula/coding-standards/commit/e7252fa611c8ef9e0a56631c3f27bf640f751037))


### Bug Fixes

* select the Renovate preset's files with managerFilePatterns ([#176](https://github.com/sinemacula/coding-standards/issues/176)) ([dbece09](https://github.com/sinemacula/coding-standards/commit/dbece094973c2db2f4daa11739362e089b7b2703))

## [1.26.0](https://github.com/sinemacula/coding-standards/compare/v1.25.0...v1.26.0) (2026-09-30)


### Features

* raise workflow action updates and pin third-party actions to a digest ([#169](https://github.com/sinemacula/coding-standards/issues/169)) ([b16540c](https://github.com/sinemacula/coding-standards/commit/b16540c94b3812a043ff493903fd32873712ab76))
* ship a shared zizmor policy for workflow audits ([#170](https://github.com/sinemacula/coding-standards/issues/170)) ([8c60df1](https://github.com/sinemacula/coding-standards/commit/8c60df1bcadf372141380775d961bf698e6d153e))

## [1.25.0](https://github.com/sinemacula/coding-standards/compare/v1.24.1...v1.25.0) (2026-09-26)


### Features

* set the shared qlty policy centrally ([#167](https://github.com/sinemacula/coding-standards/issues/167)) ([dbf60c5](https://github.com/sinemacula/coding-standards/commit/dbf60c5917192264534a018561177a1ec6c0ffe0))

## [1.24.1](https://github.com/sinemacula/coding-standards/compare/v1.24.0...v1.24.1) (2026-09-26)


### Bug Fixes

* stop trivy walking generated and installed trees ([#164](https://github.com/sinemacula/coding-standards/issues/164)) ([3590371](https://github.com/sinemacula/coding-standards/commit/3590371a4fc5ed2cafe39521c7914cbfe260be07))

## [1.24.0](https://github.com/sinemacula/coding-standards/compare/v1.23.2...v1.24.0) (2026-09-22)


### Features

* require a class to import its traits in one statement ([#161](https://github.com/sinemacula/coding-standards/issues/161)) ([354c0f5](https://github.com/sinemacula/coding-standards/commit/354c0f51c6d76289c28c8038765afee4cc3076f7))

## [1.23.2](https://github.com/sinemacula/coding-standards/compare/v1.23.1...v1.23.2) (2026-09-21)


### Bug Fixes

* hold enum case doc comments to the single-line shape the sniffs require ([#159](https://github.com/sinemacula/coding-standards/issues/159)) ([2109d00](https://github.com/sinemacula/coding-standards/commit/2109d003574d19a38c0b3a4e33f51e5630047809))

## [1.23.1](https://github.com/sinemacula/coding-standards/compare/v1.23.0...v1.23.1) (2026-09-21)


### Bug Fixes

* pin the fixer sandbox's Symfony to the declared PHP floor ([#156](https://github.com/sinemacula/coding-standards/issues/156)) ([13a6217](https://github.com/sinemacula/coding-standards/commit/13a621715cc5e56cbfcd31428d437067e1bb6782))

## [1.23.0](https://github.com/sinemacula/coding-standards/compare/v1.22.0...v1.23.0) (2026-09-10)


### Features

* hold a spec file's helpers to the documentation source keeps ([#154](https://github.com/sinemacula/coding-standards/issues/154)) ([72a5d9f](https://github.com/sinemacula/coding-standards/commit/72a5d9fd5e55776d7d96ac62b35e9cbabc3c03b7))
* require the file header to carry the summary its tags annotate ([#153](https://github.com/sinemacula/coding-standards/issues/153)) ([4c4389a](https://github.com/sinemacula/coding-standards/commit/4c4389a34bd84762914d661f52b7d44fbbde74f9))

## [1.22.0](https://github.com/sinemacula/coding-standards/compare/v1.21.0...v1.22.0) (2026-08-24)


### Features

* add the shared Swift 6 static analysis policy ([#149](https://github.com/sinemacula/coding-standards/issues/149)) ([0d8be24](https://github.com/sinemacula/coding-standards/commit/0d8be2473787663b5740fdb02a7d88674f132652))
* flag a redundant static reference in a final class ([#144](https://github.com/sinemacula/coding-standards/issues/144)) ([616b2ea](https://github.com/sinemacula/coding-standards/commit/616b2ea7e659c1bdf1b800bc870bc4742e78937e))
* flag a redundant static return type in a final class ([#139](https://github.com/sinemacula/coding-standards/issues/139)) ([526ad28](https://github.com/sinemacula/coding-standards/commit/526ad28bf37d26274eb9f854cce729d356e8a9aa))


### Bug Fixes

* gate the sensitive-parameter attribute on the declared type ([#142](https://github.com/sinemacula/coding-standards/issues/142)) ([28df678](https://github.com/sinemacula/coding-standards/commit/28df6785abaca7ad501be87dfd2c0de1908cda0f))
* stop documenting a PHPStan level that never applies ([#147](https://github.com/sinemacula/coding-standards/issues/147)) ([cf40428](https://github.com/sinemacula/coding-standards/commit/cf404289daf0033927af61c6ce69d63d9d1b0e65))
* stop faulting a method that exists only to refuse ([#146](https://github.com/sinemacula/coding-standards/issues/146)) ([ab6bf3d](https://github.com/sinemacula/coding-standards/commit/ab6bf3d9b53ec475b681487f2e03a5e69f7e6d99))
* stop stripping the only types a JavaScript file has ([#151](https://github.com/sinemacula/coding-standards/issues/151)) ([6259ef0](https://github.com/sinemacula/coding-standards/commit/6259ef03ded8d6840af893c9eef12f7d4e3440a0))

## [1.21.0](https://github.com/sinemacula/coding-standards/compare/v1.20.2...v1.21.0) (2026-07-30)


### Features

* enforce comment line-wrapping in YAML ([#136](https://github.com/sinemacula/coding-standards/issues/136)) ([6ffc5cf](https://github.com/sinemacula/coding-standards/commit/6ffc5cfbc772601bdb3163bcfc97781dbfee0b21))

## [1.20.2](https://github.com/sinemacula/coding-standards/compare/v1.20.1...v1.20.2) (2026-07-27)


### Bug Fixes

* exclude qlty-generated git hooks from editorconfig-checker ([#134](https://github.com/sinemacula/coding-standards/issues/134)) ([07cc0d6](https://github.com/sinemacula/coding-standards/commit/07cc0d6fb8d7defa899e16ce1a4cadedefaa4707))

## [1.20.1](https://github.com/sinemacula/coding-standards/compare/v1.20.0...v1.20.1) (2026-07-25)


### Bug Fixes

* broaden the unchecked-exception list ([#132](https://github.com/sinemacula/coding-standards/issues/132)) ([39ae775](https://github.com/sinemacula/coding-standards/commit/39ae775ab26be4c21466024bc135337720c40cd5))

## [1.20.0](https://github.com/sinemacula/coding-standards/compare/v1.19.1...v1.20.0) (2026-07-25)


### Features

* require checked exceptions in [@throws](https://github.com/throws) ([#130](https://github.com/sinemacula/coding-standards/issues/130)) ([4038ea7](https://github.com/sinemacula/coding-standards/commit/4038ea7cb94e759abf6d9573490ea1c523f5f82d))

## [1.19.1](https://github.com/sinemacula/coding-standards/compare/v1.19.0...v1.19.1) (2026-07-24)


### Bug Fixes

* move readonly-class enforcement to PHPStan and drop the constant-type sniff ([#128](https://github.com/sinemacula/coding-standards/issues/128)) ([f3e9416](https://github.com/sinemacula/coding-standards/commit/f3e9416c93f6152d555871e9091f1c0674e27651))

## [1.19.0](https://github.com/sinemacula/coding-standards/compare/v1.18.0...v1.19.0) (2026-07-24)


### Features

* add readonly-class and fully-qualified-constant-type sniffs ([#126](https://github.com/sinemacula/coding-standards/issues/126)) ([43f9fc2](https://github.com/sinemacula/coding-standards/commit/43f9fc2f618780e3f32f87bcbca50a3c3cdc98d2))

## [1.18.0](https://github.com/sinemacula/coding-standards/compare/v1.17.0...v1.18.0) (2026-07-22)


### Features

* add Infection mutation testing with a scoped 90% MSI gate ([#121](https://github.com/sinemacula/coding-standards/issues/121)) ([02fad1f](https://github.com/sinemacula/coding-standards/commit/02fad1fc03f0f09e3466fb6da92a5ba2a9bdd5e7))

## [1.17.0](https://github.com/sinemacula/coding-standards/compare/v1.16.0...v1.17.0) (2026-07-21)


### Features

* exempt tool-directive comments from the comment-wrap checks ([#119](https://github.com/sinemacula/coding-standards/issues/119)) ([1bf918a](https://github.com/sinemacula/coding-standards/commit/1bf918a9b8acf664ebc9ec14e7a19a8f3e4c8b13))

## [1.16.0](https://github.com/sinemacula/coding-standards/compare/v1.15.0...v1.16.0) (2026-07-21)


### Features

* leave headings, indented code and type-annotation values verbatim ([#117](https://github.com/sinemacula/coding-standards/issues/117)) ([e6dae04](https://github.com/sinemacula/coding-standards/commit/e6dae0417471145e21cb1f0be1a8ff5fead7ac53))

## [1.15.0](https://github.com/sinemacula/coding-standards/compare/v1.14.0...v1.15.0) (2026-07-21)


### Features

* deterministic comment-wrapping rules for PHP and JS/TS ([#115](https://github.com/sinemacula/coding-standards/issues/115)) ([fd8ce09](https://github.com/sinemacula/coding-standards/commit/fd8ce097ba4c4cbc20d4a9b0526468c9e2b30d1b))

## [1.14.0](https://github.com/sinemacula/coding-standards/compare/v1.13.0...v1.14.0) (2026-07-21)


### Features

* treat test-support files as test code in the ESLint base ([#113](https://github.com/sinemacula/coding-standards/issues/113)) ([56cbc79](https://github.com/sinemacula/coding-standards/commit/56cbc79b1532dc9dd126cbba3b61457856375c5a))

## [1.13.0](https://github.com/sinemacula/coding-standards/compare/v1.12.3...v1.13.0) (2026-07-20)


### Features

* add a shared TypeScript config baseline and make index-signature access type-aware ([#111](https://github.com/sinemacula/coding-standards/issues/111)) ([69013bf](https://github.com/sinemacula/coding-standards/commit/69013bf0dc269070174377d9cf8c14c2944d93ef))

## [1.12.3](https://github.com/sinemacula/coding-standards/compare/v1.12.2...v1.12.3) (2026-07-20)


### Bug Fixes

* dogfood the markdown standards in this repo's own lint ([#109](https://github.com/sinemacula/coding-standards/issues/109)) ([022907a](https://github.com/sinemacula/coding-standards/commit/022907a1a037d190a6757526cce9bc325e32366d))

## [1.12.2](https://github.com/sinemacula/coding-standards/compare/v1.12.1...v1.12.2) (2026-07-18)


### Bug Fixes

* **biome:** allow the void operator (conflicted with no-floating-promises) ([#107](https://github.com/sinemacula/coding-standards/issues/107)) ([0b506e2](https://github.com/sinemacula/coding-standards/commit/0b506e299f74e2a7b431fc427199ee8e983c5651))

## [1.12.1](https://github.com/sinemacula/coding-standards/compare/v1.12.0...v1.12.1) (2026-07-18)


### Bug Fixes

* drop pad-block-start, unsatisfiable alongside biome ([#104](https://github.com/sinemacula/coding-standards/issues/104)) ([d1d9c44](https://github.com/sinemacula/coding-standards/commit/d1d9c442b4626f01a40dc0084a64973ec18e834c))

## [1.12.0](https://github.com/sinemacula/coding-standards/compare/v1.11.0...v1.12.0) (2026-07-17)


### Features

* enforce docblock shape by member kind in PHP ([#103](https://github.com/sinemacula/coding-standards/issues/103)) ([b834f29](https://github.com/sinemacula/coding-standards/commit/b834f29d0353b0b0c7795ddc1d528493577c37a9))
* **eslint:** accept action verbs, on* handlers and typed accessors in boolean-method-name ([#101](https://github.com/sinemacula/coding-standards/issues/101)) ([50659c7](https://github.com/sinemacula/coding-standards/commit/50659c7e6c363d0a2a651a3490f57bbcad43ebff))
* shape member documentation by kind (properties, methods, enum cases) ([#100](https://github.com/sinemacula/coding-standards/issues/100)) ([4f7d76f](https://github.com/sinemacula/coding-standards/commit/4f7d76fd2e1f790bdf9aaf0933d4bff1a0bbb64c))

## [1.11.0](https://github.com/sinemacula/coding-standards/compare/v1.10.0...v1.11.0) (2026-07-17)


### Features

* align header doc tags and space every doc block ([#98](https://github.com/sinemacula/coding-standards/issues/98)) ([b6e5ce3](https://github.com/sinemacula/coding-standards/commit/b6e5ce333d99e68d6fdb5526ffa2384a9b101298))

## [1.10.0](https://github.com/sinemacula/coding-standards/compare/v1.9.2...v1.10.0) (2026-07-16)


### Features

* enforce filename casing and import grouping, add a vue preset ([#96](https://github.com/sinemacula/coding-standards/issues/96)) ([c02617e](https://github.com/sinemacula/coding-standards/commit/c02617ebcf449ccc52458dfce1bc02b26b312521))

## [1.9.2](https://github.com/sinemacula/coding-standards/compare/v1.9.1...v1.9.2) (2026-07-15)


### Bug Fixes

* keep the source manifest to exported config paths ([#93](https://github.com/sinemacula/coding-standards/issues/93)) ([6af585b](https://github.com/sinemacula/coding-standards/commit/6af585b97f55f3ae0e9dc03b706cc23333e4ad91))

## [1.9.1](https://github.com/sinemacula/coding-standards/compare/v1.9.0...v1.9.1) (2026-07-15)


### Bug Fixes

* make naming enforcement wire-friendly and exempt test throws ([#91](https://github.com/sinemacula/coding-standards/issues/91)) ([6b86663](https://github.com/sinemacula/coding-standards/commit/6b8666377fd6665e783c09dde6002dcef1d75191))

## [1.9.0](https://github.com/sinemacula/coding-standards/compare/v1.8.4...v1.9.0) (2026-07-14)


### Features

* **eslint:** add distributable ESLint custom-rule tier ([#87](https://github.com/sinemacula/coding-standards/issues/87)) ([695000e](https://github.com/sinemacula/coding-standards/commit/695000e244a8881c6b42cb7eeaa89df859c528ab))
* **eslint:** port a second batch of PHP rules to the ESLint tier ([#89](https://github.com/sinemacula/coding-standards/issues/89)) ([de9a0d5](https://github.com/sinemacula/coding-standards/commit/de9a0d52221ec58a9c56210ca5910de268b80439))

## [1.8.4](https://github.com/sinemacula/coding-standards/compare/v1.8.3...v1.8.4) (2026-06-25)


### Bug Fixes

* **phpcs:** honour docblock opt-out tags hidden behind attributes ([#85](https://github.com/sinemacula/coding-standards/issues/85)) ([5623663](https://github.com/sinemacula/coding-standards/commit/56236638a5cac998b50738c3c4183e0b07f8e2e8))

## [1.8.3](https://github.com/sinemacula/coding-standards/compare/v1.8.2...v1.8.3) (2026-06-25)


### Bug Fixes

* **phpcs:** match the method-signature length threshold to the 180 line limit ([#81](https://github.com/sinemacula/coding-standards/issues/81)) ([7097436](https://github.com/sinemacula/coding-standards/commit/7097436c9eea617eb707a66c6bff9f3aa72871f9))

## [1.8.2](https://github.com/sinemacula/coding-standards/compare/v1.8.1...v1.8.2) (2026-06-24)


### Bug Fixes

* re-release to verify the dependency-updates pipeline ([#79](https://github.com/sinemacula/coding-standards/issues/79)) ([e7a3a36](https://github.com/sinemacula/coding-standards/commit/e7a3a3656ca88c60ab9166cd80b042d75932f5f3))

## [1.8.1](https://github.com/sinemacula/coding-standards/compare/v1.8.0...v1.8.1) (2026-06-24)


### Bug Fixes

* **ci:** pin renovate action to a resolvable tag ([#75](https://github.com/sinemacula/coding-standards/issues/75)) ([96cd387](https://github.com/sinemacula/coding-standards/commit/96cd387468e7b600adfa6296d3628621aca05999))

## [1.8.0](https://github.com/sinemacula/coding-standards/compare/v1.7.2...v1.8.0) (2026-06-24)


### Features

* **ci:** self-hosted Renovate to auto-bump consumers on release ([#73](https://github.com/sinemacula/coding-standards/issues/73)) ([11845e5](https://github.com/sinemacula/coding-standards/commit/11845e55a0070804fbada3dd67c10a216f1a193c))

## [1.7.2](https://github.com/sinemacula/coding-standards/compare/v1.7.1...v1.7.2) (2026-06-23)


### Bug Fixes

* **qlty:** drop phpcs driver block from source.toml that broke all exports ([#71](https://github.com/sinemacula/coding-standards/issues/71)) ([660a74a](https://github.com/sinemacula/coding-standards/commit/660a74aacb57770dd8b04dd953c8e8711ec7b4f6))

## [1.7.1](https://github.com/sinemacula/coding-standards/compare/v1.7.0...v1.7.1) (2026-06-23)


### Bug Fixes

* **phpstan:** exempt test classes from sineMacula.mutableStaticProperty ([#69](https://github.com/sinemacula/coding-standards/issues/69)) ([6121a63](https://github.com/sinemacula/coding-standards/commit/6121a63f7f357346b36e32c53dcbb1320927f5b9))

## [1.7.0](https://github.com/sinemacula/coding-standards/compare/v1.6.0...v1.7.0) (2026-06-23)


### Features

* **phpcs:** documented-swallow empty-catch sniff ([#66](https://github.com/sinemacula/coding-standards/issues/66)) ([c026642](https://github.com/sinemacula/coding-standards/commit/c026642693ac19134394d940cab4c6014749cf01))
* **phpstan:** flag static properties only when written at runtime ([#63](https://github.com/sinemacula/coding-standards/issues/63)) ([11882cf](https://github.com/sinemacula/coding-standards/commit/11882cf22c944ad3e4a7b4029151eaa543d5e4a8))


### Bug Fixes

* **phpcs:** accept past-tense and idiomatic boolean method names ([#67](https://github.com/sinemacula/coding-standards/issues/67)) ([0e8d37f](https://github.com/sinemacula/coding-standards/commit/0e8d37f574b60842f427359ee62348853ed06a65))
* **phpcs:** allow snake_case data-object access (exclude MemberNotCamelCaps) ([#61](https://github.com/sinemacula/coding-standards/issues/61)) ([0e26903](https://github.com/sinemacula/coding-standards/commit/0e269036cc2d75c73a9dae042fdf8090e7ab46ca))
* **phpcs:** drop UnusedParameter (near-total false-positives) ([#62](https://github.com/sinemacula/coding-standards/issues/62)) ([a054fb6](https://github.com/sinemacula/coding-standards/commit/a054fb6c53f948e34b38f4c1b5484f39d1e7d113))
* **phpcs:** exclude InlineComment.DocBlock false-positives ([#60](https://github.com/sinemacula/coding-standards/issues/60)) ([c1b89e7](https://github.com/sinemacula/coding-standards/commit/c1b89e703e421ea5bb67d6ba3ff06822b5b77c75))
* **phpcs:** exempt test classes from RequireReadonlyPublicProperty ([#65](https://github.com/sinemacula/coding-standards/issues/65)) ([d1b0442](https://github.com/sinemacula/coding-standards/commit/d1b044273f23e61fcf8fc815f87aae23828948d6))
* **phpcs:** exempt test classes from RequireSensitiveParameter ([#68](https://github.com/sinemacula/coding-standards/issues/68)) ([6f33bb3](https://github.com/sinemacula/coding-standards/commit/6f33bb31165d138302617f777d96340d56bbb643))
* **phpcs:** raise cognitive complexity limit to 10 ([#64](https://github.com/sinemacula/coding-standards/issues/64)) ([1d23cad](https://github.com/sinemacula/coding-standards/commit/1d23cadce3745d94ca50f9e38c1ef24b19372cf7))
* **phpcs:** tolerate tool-directive comments and colliding FQCNs ([#58](https://github.com/sinemacula/coding-standards/issues/58)) ([4126863](https://github.com/sinemacula/coding-standards/commit/41268633294e70d9757edff1fccae7e01f639288))

## [1.6.0](https://github.com/sinemacula/coding-standards/compare/v1.5.1...v1.6.0) (2026-06-22)


### Features

* **phpcs:** blank-line padding for promoted constructors ([#57](https://github.com/sinemacula/coding-standards/issues/57)) ([dfe9488](https://github.com/sinemacula/coding-standards/commit/dfe948845694e1ee264956cfcfd6cf5ff94a3685))
* **phpstan:** [@managed-static](https://github.com/managed-static) opt-out for the mutable-static rule ([#55](https://github.com/sinemacula/coding-standards/issues/55)) ([3ee6af4](https://github.com/sinemacula/coding-standards/commit/3ee6af4bba039159344a8d295c538045da6a203a))


### Bug Fixes

* **phpcs:** skip RequireReadonlyPublicProperty in readonly classes ([#53](https://github.com/sinemacula/coding-standards/issues/53)) ([9c88811](https://github.com/sinemacula/coding-standards/commit/9c888119b9df89ca0564172d49bdf9e6a5248859))

## [1.5.1](https://github.com/sinemacula/coding-standards/compare/v1.5.0...v1.5.1) (2026-06-21)


### Bug Fixes

* **qlty:** accept phpcs 4.x exit code 3 so findings aren't dropped ([#51](https://github.com/sinemacula/coding-standards/issues/51)) ([df42e16](https://github.com/sinemacula/coding-standards/commit/df42e16d2b16f09e9d9ecaffec92c01fd2d69f17))

## [1.5.0](https://github.com/sinemacula/coding-standards/compare/v1.4.0...v1.5.0) (2026-06-21)


### Features

* **phpcs:** support PHP_CodeSniffer 4.x ([#49](https://github.com/sinemacula/coding-standards/issues/49)) ([f7ebff3](https://github.com/sinemacula/coding-standards/commit/f7ebff32328168da1152b9d2b350e7d62326f244))

## [1.4.0](https://github.com/sinemacula/coding-standards/compare/v1.3.1...v1.4.0) (2026-06-21)


### Features

* **phpcs:** allow handle() as a boolean method name ([#41](https://github.com/sinemacula/coding-standards/issues/41)) ([c9df7c9](https://github.com/sinemacula/coding-standards/commit/c9df7c9fadcf00f7bf89b78f9270b7fab2c71f72))
* **phpcs:** require traits to live in a Concerns namespace ([#42](https://github.com/sinemacula/coding-standards/issues/42)) ([7029c60](https://github.com/sinemacula/coding-standards/commit/7029c60798f861a899df7a9091fd84532a7120fb))

## [1.3.1](https://github.com/sinemacula/coding-standards/compare/v1.3.0...v1.3.1) (2026-06-20)


### Bug Fixes

* **phpcs:** stop forcing leading underscore on private methods ([#37](https://github.com/sinemacula/coding-standards/issues/37)) ([c7f3003](https://github.com/sinemacula/coding-standards/commit/c7f30035d0eada77846ecc749b5e464434bc785b))

## [1.3.0](https://github.com/sinemacula/coding-standards/compare/v1.2.0...v1.3.0) (2026-06-20)


### Features

* **cs-fixer:** enable multiline_promoted_properties ([#33](https://github.com/sinemacula/coding-standards/issues/33)) ([cc084dd](https://github.com/sinemacula/coding-standards/commit/cc084ddcb75f0fe1d5ca9b231124bcd76e0c8b3f))
* **phpcs:** 13 custom sniffs (naming, types, design, metrics, comments, exceptions) ([#30](https://github.com/sinemacula/coding-standards/issues/30)) ([99bf044](https://github.com/sinemacula/coding-standards/commit/99bf0447ae15ca366f985d93541c57d2407dd5e0))
* **phpcs:** add ValidEnumCaseName sniff for SCREAMING_SNAKE_CASE enum cases ([#29](https://github.com/sinemacula/coding-standards/issues/29)) ([b435d21](https://github.com/sinemacula/coding-standards/commit/b435d212d8f5dfa9819f2ac0f07ca1f96666f925))
* **php:** expand phpcs/Slevomat ruleset and enable strict types ([#27](https://github.com/sinemacula/coding-standards/issues/27)) ([e410dca](https://github.com/sinemacula/coding-standards/commit/e410dcaef8a06de7ccd7b6328591c19e117a244c))
* **phpstan:** rule harness, #[\Override] enforcement, no-mutable-static rule ([#32](https://github.com/sinemacula/coding-standards/issues/32)) ([2e02605](https://github.com/sinemacula/coding-standards/commit/2e026051efd663fb9b4519927b7030e756d2e708))
* review-items pass - predicate naming, disallow mixed, readonly public properties ([#34](https://github.com/sinemacula/coding-standards/issues/34)) ([af2cbc1](https://github.com/sinemacula/coding-standards/commit/af2cbc15d6e7375aeb3895c0d55b8e63cb23aad4))

## [1.2.0](https://github.com/sinemacula/coding-standards/compare/v1.1.3...v1.2.0) (2026-06-16)


### Features

* **markdownlint:** exclude generated CHANGELOG.md from linting ([#25](https://github.com/sinemacula/coding-standards/issues/25)) ([89b95e7](https://github.com/sinemacula/coding-standards/commit/89b95e7e463fcc1539265aedfaa7e0e8b1918b6d))
