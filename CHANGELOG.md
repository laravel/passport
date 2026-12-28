# Release Notes

## [Unreleased](https://github.com/laravel/passport/compare/v13.15.0...13.x)

## [v13.15.0](https://github.com/laravel/passport/compare/v13.14.0...v13.15.0) - 2026-12-27

### What's Changed

* \[13.x\] Fix package name in Boost skill's search-docs example by [@pbucko1](https://github.com/pbucko1) in https://github.com/laravel/passport/pull/1974
* \[13.x\] Resolve the resource server only when a bearer token is validated by [@calebdw](https://github.com/calebdw) in https://github.com/laravel/passport/pull/1976
* Bump shivammathur/setup-php from 2.40.0 to 2.41.0 in the github-actions group by [@dependabot](https://github.com/dependabot)\[bot\] in https://github.com/laravel/passport/pull/1977
* Identify resolved clients only by their resolvable identifier by [@pushpak1300](https://github.com/pushpak1300) in https://github.com/laravel/passport/pull/1978
* Ask for approval again when resolved clients redirect to a native app by [@pushpak1300](https://github.com/pushpak1300) in https://github.com/laravel/passport/pull/1979

### New Contributors

* [@pbucko1](https://github.com/pbucko1) made their first contribution in https://github.com/laravel/passport/pull/1974
* [@calebdw](https://github.com/calebdw) made their first contribution in https://github.com/laravel/passport/pull/1976

**Full Changelog**: https://github.com/laravel/passport/compare/v13.14.0...v13.15.0

## [v13.14.0](https://github.com/laravel/passport/compare/v13.13.0...v13.14.0) - 2026-12-14

### What's Changed

* Use the client model to detect resolvable client identifiers by [@pushpak1300](https://github.com/pushpak1300) in https://github.com/laravel/passport/pull/1971
* Treat refresh tokens without an access token as revoked by [@pushpak1300](https://github.com/pushpak1300) in https://github.com/laravel/passport/pull/1973

**Full Changelog**: https://github.com/laravel/passport/compare/v13.13.0...v13.14.0

## [v13.13.0](https://github.com/laravel/passport/compare/v13.12.0...v13.13.0) - 2026-12-07

### What's Changed

* Restore phpseclib 3 support by [@bytestream](https://github.com/bytestream) in https://github.com/laravel/passport/pull/1968
* Add stateless authorization code grant clients by [@pushpak1300](https://github.com/pushpak1300) in https://github.com/laravel/passport/pull/1969
* Add client resolver for custom client identifiers by [@pushpak1300](https://github.com/pushpak1300) in https://github.com/laravel/passport/pull/1970
* Help PHPStan understand the client properties by [@lode](https://github.com/lode) in https://github.com/laravel/passport/pull/1972

### New Contributors

* [@bytestream](https://github.com/bytestream) made their first contribution in https://github.com/laravel/passport/pull/1968
* [@lode](https://github.com/lode) made their first contribution in https://github.com/laravel/passport/pull/1972

**Full Changelog**: https://github.com/laravel/passport/compare/v13.12.0...v13.13.0

## [v13.12.0](https://github.com/laravel/passport/compare/v13.11.0...v13.12.0) - 2026-11-12

### What's Changed

* Dependency floor bump by [@pushpak1300](https://github.com/pushpak1300) in https://github.com/laravel/passport/pull/1960
* \[13.x\] Allow compatible phpseclib updates by [@raghavji2050](https://github.com/raghavji2050) in https://github.com/laravel/passport/pull/1961

### New Contributors

* [@raghavji2050](https://github.com/raghavji2050) made their first contribution in https://github.com/laravel/passport/pull/1961

**Full Changelog**: https://github.com/laravel/passport/compare/v13.11.0...v13.12.0

## [v13.11.0](https://github.com/laravel/passport/compare/v13.10.0...v13.11.0) - 2026-10-14

### What's Changed

* Remove security policy in favor of the org-wide default by [@pushpak1300](https://github.com/pushpak1300) in https://github.com/laravel/passport/pull/1954
* Test Improvements by [@crynobone](https://github.com/crynobone) in https://github.com/laravel/passport/pull/1955
* Experimental supports for PHP 8.6 by [@crynobone](https://github.com/crynobone) in https://github.com/laravel/passport/pull/1953
* Bump shivammathur/setup-php from 2.37.2 to 2.40.0 in the github-actions group by [@dependabot](https://github.com/dependabot)\[bot\] in https://github.com/laravel/passport/pull/1956

**Full Changelog**: https://github.com/laravel/passport/compare/v13.10.0...v13.11.0

## [v13.10.0](https://github.com/laravel/passport/compare/v13.9.0...v13.10.0) - 2026-10-08

* Test Improvements by [@crynobone](https://github.com/crynobone) in https://github.com/laravel/passport/pull/1946
* Test Improvements by [@crynobone](https://github.com/crynobone) in https://github.com/laravel/passport/pull/1947
* Fix `passport:purge` preserve Access Tokens linked to active Refresh Tokens by [@crynobone](https://github.com/crynobone) in https://github.com/laravel/passport/pull/1949
* \[13.x\] Return invalid client for malformed UUID client IDs by [@0x15f](https://github.com/0x15f) in https://github.com/laravel/passport/pull/1950
* \[13.x\] Make `Passport::clientCredentialsTokensExpireIn()` non-nullable by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1952
* \[13.x\] Fix validation of client unique IDs by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1951

## [v13.9.0](https://github.com/laravel/passport/compare/v13.8.0...v13.9.0) - 2026-09-28

* Fix JSON API client lookups for owner columns by [@jasonmccreary](https://github.com/jasonmccreary) in https://github.com/laravel/passport/pull/1943
* Migration from Mockery to Double by [@jasonmccreary](https://github.com/jasonmccreary) in https://github.com/laravel/passport/pull/1942
* \[13.x\] Fix CI and consolidate HTTP tests by [@jasonmccreary](https://github.com/jasonmccreary) in https://github.com/laravel/passport/pull/1944
* Bump to Double v1 by [@jasonmccreary](https://github.com/jasonmccreary) in https://github.com/laravel/passport/pull/1945

## [v13.8.0](https://github.com/laravel/passport/compare/v13.7.6...v13.8.0) - 2026-08-28

* Upgrade phpseclib to v4 by [@godismyjudge95](https://github.com/godismyjudge95) in https://github.com/laravel/passport/pull/1939

## [v13.7.6](https://github.com/laravel/passport/compare/v13.7.5...v13.7.6) - 2026-07-22

* \[13.x\] Clarify grant_types migration is required for integer-based cl… by [@jaapredeker](https://github.com/jaapredeker) in https://github.com/laravel/passport/pull/1913
* Pin GitHub Actions to commit SHAs and add Dependabot config by [@joetannenbaum](https://github.com/joetannenbaum) in https://github.com/laravel/passport/pull/1915
* Bump shivammathur/setup-php from 2.37.0 to 2.37.1 in the github-actions group by [@dependabot](https://github.com/dependabot)\[bot\] in https://github.com/laravel/passport/pull/1921
* Add Dependabot cooldown of 5 days by [@nunomaduro](https://github.com/nunomaduro) in https://github.com/laravel/passport/pull/1922
* Enable Dependabot auto-merge by [@nunomaduro](https://github.com/nunomaduro) in https://github.com/laravel/passport/pull/1928
* Bump actions/checkout from 6.0.2 to 6.0.3 in the github-actions group by [@dependabot](https://github.com/dependabot)\[bot\] in https://github.com/laravel/passport/pull/1931
* Bump shivammathur/setup-php from 2.37.1 to 2.37.2 in the github-actions group by [@dependabot](https://github.com/dependabot)\[bot\] in https://github.com/laravel/passport/pull/1933
* Bump actions/checkout from 6.0.3 to 7.0.0 in the github-actions group by [@dependabot](https://github.com/dependabot)\[bot\] in https://github.com/laravel/passport/pull/1935
* Fix enum support for database connection name by [@rickgoemans](https://github.com/rickgoemans) in https://github.com/laravel/passport/pull/1936
* Bump actions/checkout from 7.0.0 to 7.0.1 in the github-actions group by [@dependabot](https://github.com/dependabot)\[bot\] in https://github.com/laravel/passport/pull/1937

## [v13.7.5](https://github.com/laravel/passport/compare/v13.7.4...v13.7.5) - 2026-04-16

* Add notice of invalid tokens when user and client id match by [@Levivb](https://github.com/Levivb) in https://github.com/laravel/passport/pull/1910
* Clarify that running `passport:hash` is not optional by [@bram-pkg](https://github.com/bram-pkg) in https://github.com/laravel/passport/pull/1911

## [v13.7.4](https://github.com/laravel/passport/compare/v13.7.3...v13.7.4) - 2026-04-09

* \[13.x\] Support space-delimited prompt parameter by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1906

## [v13.7.3](https://github.com/laravel/passport/compare/v13.7.2...v13.7.3) - 2026-04-07

* \[13.x\] Fix session JSON serialization by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1905

## [v13.7.2](https://github.com/laravel/passport/compare/v13.7.1...v13.7.2) - 2026-04-02

* \[13.X\] fix: resolve user as null when user ID matches client ID on integer key setups by [@Can-Kar](https://github.com/Can-Kar) in https://github.com/laravel/passport/pull/1902

> This change permanently invalidates client credential tokens for any user whose user ID happens to match the client ID of the token issuer.
>
## [v13.7.1](https://github.com/laravel/passport/compare/v13.7.0...v13.7.1) - 2026-04-01

* Prevent user impersonation via client credentials token by [@pushpak1300](https://github.com/pushpak1300) in https://github.com/laravel/passport/pull/1901

## [v13.7.0](https://github.com/laravel/passport/compare/v13.6.0...v13.7.0) - 2026-03-21

* \[13.x\] Add  middleware attribute by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1897

## [v13.6.0](https://github.com/laravel/passport/compare/v13.5.0...v13.6.0) - 2026-03-05

* Add Boost skill for Passport development by [@pushpak1300](https://github.com/pushpak1300) in https://github.com/laravel/passport/pull/1893

## [v13.5.0](https://github.com/laravel/passport/compare/v13.4.4...v13.5.0) - 2026-02-23

* Add mixin annotation for `Token` model in `AccessToken` by [@fjkorf](https://github.com/fjkorf) in https://github.com/laravel/passport/pull/1886
* Add dedicated token lifetime for client credentials grant by [@sajanp](https://github.com/sajanp) in https://github.com/laravel/passport/pull/1880
* Add missing `OAuthenticatable` interface step to upgrade guide by [@FeBe95](https://github.com/FeBe95) in https://github.com/laravel/passport/pull/1887
* Improve code syntax highlighting in upgrade guide by [@FeBe95](https://github.com/FeBe95) in https://github.com/laravel/passport/pull/1890
* Allow custom middleware to be registered by [@timacdonald](https://github.com/timacdonald) in https://github.com/laravel/passport/pull/1892
* Update UPGRADE.md by [@siarheipashkevich](https://github.com/siarheipashkevich) in https://github.com/laravel/passport/pull/1891

## [v13.4.4](https://github.com/laravel/passport/compare/v13.4.3...v13.4.4) - 2026-02-09

* \[13.x\] Supports Laravel 13 by [@crynobone](https://github.com/crynobone) in https://github.com/laravel/passport/pull/1885
* \[13.x\] Add `can` and `cant` methods to `Token` model by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1882

## [v13.4.3](https://github.com/laravel/passport/compare/v13.4.2...v13.4.3) - 2025-12-22

* \[13.x\] Allow `firebase/php-jwt` v7 by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1879

## [v13.4.2](https://github.com/laravel/passport/compare/v13.4.1...v13.4.2) - 2025-12-15

* \[13.x\] PHP 8.5 Compatibility by [@crynobone](https://github.com/crynobone) in https://github.com/laravel/passport/pull/1869
* Remove the usage of deprecated `$request->get()` by [@hivokas](https://github.com/hivokas) in https://github.com/laravel/passport/pull/1873
* \[13.x\] Allow setting the client with `Passport::actingAs()` by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1876

## [v13.4.1](https://github.com/laravel/passport/compare/v13.4.0...v13.4.1) - 2025-11-21

* \[13.x\] Fix possible 500 error when retrieving user on token guard by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1871

## [v13.4.0](https://github.com/laravel/passport/compare/v13.3.0...v13.4.0) - 2025-11-02

* \[13.x\] Add static setter for authorizationServerResponseType by [@RSpeekenbrink](https://github.com/RSpeekenbrink) in https://github.com/laravel/passport/pull/1867

## [v13.3.0](https://github.com/laravel/passport/compare/v13.2.2...v13.3.0) - 2025-10-26

* chore(UPGRADE): v13, update oauth_clients table schema changes by [@maximepvrt](https://github.com/maximepvrt) in https://github.com/laravel/passport/pull/1865
* feat: Allow `findForPassport` to optionally receive the OAuth client by [@maximepvrt](https://github.com/maximepvrt) in https://github.com/laravel/passport/pull/1866

## [v13.2.2](https://github.com/laravel/passport/compare/v13.2.1...v13.2.2) - 2025-10-10

* Fix »OAuth Client Table Changes« migration snippet in the upgrade guide by [@hettiger](https://github.com/hettiger) in https://github.com/laravel/passport/pull/1859
* \[13.x\] Fix accessing the plain secret after creating a new confidential client via deprecated `ClientController::store` by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1861

## [v13.2.1](https://github.com/laravel/passport/compare/v13.2.0...v13.2.1) - 2025-09-15

* \[13.x\] add trailing commas in multiline constructor signatures by [@browner12](https://github.com/browner12) in https://github.com/laravel/passport/pull/1848
* Update Client Model by [@samsin33](https://github.com/samsin33) in https://github.com/laravel/passport/pull/1850
* \[13.x\] Test Improvements by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1853
* \[13.x\] Fix issuing PAT with configured trusted hosts by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1852

## [v13.2.0](https://github.com/laravel/passport/compare/v13.1.0...v13.2.0) - 2025-08-19

* \[13.x\] Added device code grant exception to purge command by [@SuperDJ](https://github.com/SuperDJ) in https://github.com/laravel/passport/pull/1846

## [v13.1.0](https://github.com/laravel/passport/compare/v13.0.6...v13.1.0) - 2025-08-07

* \[13.x\] Add an option to disable device code grant by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1842
* \[13.x\] Add an upgrade guide entry for key file permissions by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1841
* \[13.x\] Fallback to list of auth user providers if no auth guard for Passport is defined by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1840
* \[13.x\] Add an optional migration for `oauth_clients` table to the upgrade guide by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1843
* Fix viewPrefix Method to Match Documentation Example by [@trippo](https://github.com/trippo) in https://github.com/laravel/passport/pull/1844

## [v13.0.6](https://github.com/laravel/passport/compare/v13.0.5...v13.0.6) - 2025-07-10

* \[13.x\] Fix broken token relation when auth identifier is not PK by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1835

## [v13.0.5](https://github.com/laravel/passport/compare/v13.0.4...v13.0.5) - 2025-06-12

* \[13.x\] Fix Exception Caused by Missing `AccessToken` Attributes by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1829

## [v13.0.4](https://github.com/laravel/passport/compare/v13.0.3...v13.0.4) - 2025-06-06

* \[13.x\] Fix skipping authorization consent when no scopes are requested by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1825
* \[13.x\] Document changes to `oauth_clients` table in upgrade guide by [@gdebrauwer](https://github.com/gdebrauwer) in https://github.com/laravel/passport/pull/1823

## [v13.0.3](https://github.com/laravel/passport/compare/v13.0.2...v13.0.3) - 2025-06-02

* \[13.x\] Fix object returned by mocked `validateAuthenticatedRequest()` method in `Passport::actingAsClient()` method by [@gdebrauwer](https://github.com/gdebrauwer) in https://github.com/laravel/passport/pull/1822

## [v13.0.2](https://github.com/laravel/passport/compare/v13.0.1...v13.0.2) - 2025-05-27

* Changed getTokenFromRequest method to handle null value and prevent type error by [@eldair](https://github.com/eldair) in https://github.com/laravel/passport/pull/1819
* fix: possible php error if redirect column is an empty string by [@Tofandel](https://github.com/Tofandel) in https://github.com/laravel/passport/pull/1821

## [v13.0.1](https://github.com/laravel/passport/compare/v13.0.0...v13.0.1) - 2025-05-07

* \[13.x\] Fix access to undefined route by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1812
* \[13.x\] Fix access to uninitialised typed static property by [@owenvoke](https://github.com/owenvoke) in https://github.com/laravel/passport/pull/1811
* Use isset to check for initialisation by [@patrickomeara](https://github.com/patrickomeara) in https://github.com/laravel/passport/pull/1813
* \[13.x\] Fix middleware type error by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1815

## [v13.0.0](https://github.com/laravel/passport/compare/v12.4.2...v13.0.0) - 2025-04-25

* \[13.x\] Support OAuth2 Server v9 by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1734
* \[13.x\] Always hash client secret by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1745
* \[13.x\] Remove redundant PAT client table and model by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1749
* \[13.x\] Fix determining revoked records by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1751
* \[13.x\] Use the `oauth_scopes` property of the bearer token on `TokenGuard` by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1755
* \[13.x\] Refactor migrations by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1759
* \[13.x\] Cleanup by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1758
* \[13.x\] Use unique IDs on client model by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1757
* \[13.x\] Force confidential PAT client by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1761
* \[13.x\] Fix register a custom rendering closure for `OAuthServerException` by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1763
* \[13.x\] Use UUID to identify clients by default by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1764
* \[13.x\] Disable PAT requests by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1766
* \[13.x\] Cleanup and add feature tests by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1767
* \[13.x\] Always validate auth token  by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1769
* \[13.x\] Configure the user provider for PAT by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1768
* \[13.x\] Fix user-token relations by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1773
* \[13.x\] Make client RFC compatible by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1744
* \[13.x\] Fix skipping consent prompt by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1777
* \[13.x\] Improve issuing PATs by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1780
* \[13.x\] Fix clients confidentiality by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1782
* \[13.x\] Make Passport headless (Support Laravel Jetstream and Breeze) by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1771
* \[13.x\] Improve performance, fix minor bugs, and add tests by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1783
* bug: mockery not setup correctly by [@JimTools](https://github.com/JimTools) in https://github.com/laravel/passport/pull/1785
* \[13.x\] Cleanup, improve types and tests by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1788
* \[13.x\] Enhance error responses by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1791
* \[13.x\] Rename `CheckClientCredentials` middleware by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1792
* \[13.x\] Improve resolving and converting PSR responses by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1793
* \[13.x\] Deprecate JSON API by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1778
* \[13.x\] Add new `EnsureClientIsResourceOwner` middleware by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1794
* \[13.x\] Make revoking refresh tokens optional by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1790
* \[13.x\] Validate key files' permissions by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1789
* \[13.x\] Determine if the client handles the specified grant by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1762
* \[13.x\] Device Authorization Grant RFC8628 by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1750
* \[13.x\] Release Passport 13.x by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1797

## [v12.4.2](https://github.com/laravel/passport/compare/v12.4.1...v12.4.2) - 2025-02-12

* \[12.x\] Update property annotation for $userId to match constructor type by [@ukkok](https://github.com/ukkok) in https://github.com/laravel/passport/pull/1805

## [v12.4.1](https://github.com/laravel/passport/compare/v12.4.0...v12.4.1) - 2025-01-28

* Supports Laravel 12 by [@crynobone](https://github.com/crynobone) in https://github.com/laravel/passport/pull/1803

## [v12.4.0](https://github.com/laravel/passport/compare/v12.3.1...v12.4.0) - 2025-01-13

* \[12.x\] Supports PHP 8.4 by [@crynobone](https://github.com/crynobone) in https://github.com/laravel/passport/pull/1799

## [v12.3.1](https://github.com/laravel/passport/compare/v12.3.0...v12.3.1) - 2024-11-11

* Update logo to support dark/light theme by [@milewski](https://github.com/milewski) in https://github.com/laravel/passport/pull/1787
* Fix repeated word "the" in upgrade guide by [@caendesilva](https://github.com/caendesilva) in https://github.com/laravel/passport/pull/1798

## [v12.3.0](https://github.com/laravel/passport/compare/v12.2.1...v12.3.0) - 2024-08-05

* \[12.x\] Add access token revoked event by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1776

## [v12.2.1](https://github.com/laravel/passport/compare/v12.2.0...v12.2.1) - 2024-07-10

* \[12.x\] Fix purge command by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1772

## [v12.2.0](https://github.com/laravel/passport/compare/v12.1.0...v12.2.0) - 2024-04-17

* \[12.x\] Add `refreshToken` relation to `Token` model by [@gdebrauwer](https://github.com/gdebrauwer) in https://github.com/laravel/passport/pull/1739

## [v12.1.0](https://github.com/laravel/passport/compare/v12.0.3...v12.1.0) - 2024-04-15

* \[12.x\] Make Passport's database connection configurable by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1738

## [v12.0.3](https://github.com/laravel/passport/compare/v12.0.2...v12.0.3) - 2024-04-05

* Adjust newFactory method visibility by [@brandonfarber](https://github.com/brandonfarber) in https://github.com/laravel/passport/pull/1735

## [v12.0.2](https://github.com/laravel/passport/compare/v12.0.1...v12.0.2) - 2024-03-21

* \[12.x\] Make commands lazy by [@timacdonald](https://github.com/timacdonald) in https://github.com/laravel/passport/pull/1731
* \[12.x\] Allow token "expires in" to be defined as date interval by [@jacobmllr95](https://github.com/jacobmllr95) in https://github.com/laravel/passport/pull/1733

## [v12.0.1](https://github.com/laravel/passport/compare/v12.0.0...v12.0.1) - 2024-03-14

* \[12.x\] Cast session lifetime to int by [@kindslayer](https://github.com/kindslayer) in https://github.com/laravel/passport/pull/1727
* \[12.x\] Fixes used version of L9 by [@nunomaduro](https://github.com/nunomaduro) in https://github.com/laravel/passport/pull/1730

## [v12.0.0](https://github.com/laravel/passport/compare/v11.10.6...v12.0.0) - 2024-03-12

* \[12.x\] Adds Laravel 11 support by [@nunomaduro](https://github.com/nunomaduro) in https://github.com/laravel/passport/pull/1702
* \[12.x\] Disable password grant by default by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1715
* \[12.x\] Make `Client::$plainSecret` public by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1719
* \[12.x\] Use more secure key permissions by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1721
* \[12.x\] Enhance console commands by [@hafezdivandari](https://github.com/hafezdivandari) in https://github.com/laravel/passport/pull/1724

## [v11.10.6](https://github.com/laravel/passport/compare/v11.10.5...v11.10.6) - 2024-03-01

* Check that properties `grant_types` and  `scopes` exist by [@uintaam](https://github.com/uintaam) in https://github.com/laravel/passport/pull/1722

## [v11.10.5](https://github.com/laravel/passport/compare/v11.10.4...v11.10.5) - 2024-02-09

* \[11.x\] Fix getting/setting client scopes and grant types by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1717

## [v11.10.4](https://github.com/laravel/passport/compare/v11.10.2...v11.10.4) - 2024-01-30

* Consistently retrieve client uuids value from Passport by [@rojtjo](https://github.com/rojtjo) in https://github.com/laravel/passport/pull/1711
* \[11.x\] Allow developers to disable the password grant type by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1712

## [v11.10.2](https://github.com/laravel/passport/compare/v11.10.1...v11.10.2) - 2024-01-17

* Add getScopesAttribute and getScopesAttribute methods by [@uintaam](https://github.com/uintaam) in https://github.com/laravel/passport/pull/1709

## [v11.10.1](https://github.com/laravel/passport/compare/v11.10.0...v11.10.1) - 2024-01-10

* \[11.x\] Allow unsetting a user's access token by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1698
* \[11.x\] Add getGrantTypesAttribute method to fix Eloquent strict mode error by [@gdebrauwer](https://github.com/gdebrauwer) in https://github.com/laravel/passport/pull/1705

## [v11.10.0](https://github.com/laravel/passport/compare/v11.9.2...v11.10.0) - 2023-11-02

- \[11.x\] Named static methods for middleware by [@michaelnabil230](https://github.com/michaelnabil230) in https://github.com/laravel/passport/pull/1695
- Simplify Conditional Statement by [@michaelnabil230](https://github.com/michaelnabil230) in https://github.com/laravel/passport/pull/1696

## [v11.9.2](https://github.com/laravel/passport/compare/v11.9.1...v11.9.2) - 2023-10-16

- Add return to revokeRefreshTokensByAccessTokenId method by [@aminkhoshzahmat](https://github.com/aminkhoshzahmat) in https://github.com/laravel/passport/pull/1693

## [v11.9.1](https://github.com/laravel/passport/compare/v11.9.0...v11.9.1) - 2023-09-01

- \[11.x\] Allow scope repository to be constructed without parameters by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1686

## [v11.9.0](https://github.com/laravel/passport/compare/v11.8.8...v11.9.0) - 2023-08-29

- \[11.x\] Add the ability to limit scopes by client by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1682
- \[11.x\] Add support for inherited scopes when limiting scopes on clients by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1683

## [v11.8.8](https://github.com/laravel/passport/compare/v11.8.7...v11.8.8) - 2023-07-07

- Add generics to client factory by [@axlon](https://github.com/axlon) in https://github.com/laravel/passport/pull/1669
- Update composer.json by [@Smoggert](https://github.com/Smoggert) in https://github.com/laravel/passport/pull/1674
- Update composer.json by [@drhoussem](https://github.com/drhoussem) in https://github.com/laravel/passport/pull/1677

## [v11.8.7](https://github.com/laravel/passport/compare/v11.8.6...v11.8.7) - 2023-04-28

- Revert "\[11.x\] Add Provider Guard to ClientRepository for Personal Access Clients" by @driesvints in https://github.com/laravel/passport/pull/1658

## [v11.8.6](https://github.com/laravel/passport/compare/v11.8.5...v11.8.6) - 2023-04-24

- Add Provider Guard to ClientRepository for Personal Access Clients by @michaelnabil230 in https://github.com/laravel/passport/pull/1655

## [v11.8.5](https://github.com/laravel/passport/compare/v11.8.4...v11.8.5) - 2023-04-04

- Allow `lcobucci/jwt` v5 and cleaned up version constraints by @GrahamCampbell in https://github.com/laravel/passport/pull/1649
- Pass user identifier through to finalize scopes in personal access grant by @GrahamCampbell in https://github.com/laravel/passport/pull/1650

## [v11.8.4](https://github.com/laravel/passport/compare/v11.8.3...v11.8.4) - 2023-03-18

- Removed deprecated `dates` property from `RefreshToken` model by @siarheipashkevich in https://github.com/laravel/passport/pull/1645
- Removed deprecated `dates` property from `AuthCode` model by @siarheipashkevich in https://github.com/laravel/passport/pull/1644
- Fix doc block types by @hafezdivandari in https://github.com/laravel/passport/pull/1647

## [v11.8.3](https://github.com/laravel/passport/compare/v11.8.2...v11.8.3) - 2023-03-01

- Allow overriding the `AccessToken` class by @hafezdivandari in https://github.com/laravel/passport/pull/1638
- Make `$userId` nullable in `ClientRepository->createPersonalAccessClient` by @bram-pkg in https://github.com/laravel/passport/pull/1642

## [v11.8.2](https://github.com/laravel/passport/compare/v11.8.1...v11.8.2) - 2023-02-20

- Re-apply "Added AuthenticationException to extend the behaviour of Laravel's default exception handler" by @driesvints in https://github.com/laravel/passport/commit/67c3e336af163f6eba5dbca8e5db46275ff0e433

## [v11.8.1](https://github.com/laravel/passport/compare/v11.8.0...v11.8.1) - 2023-02-20

- Revert "Move AuthenticationException into the scope of Laravel Passport" by @driesvints in https://github.com/laravel/passport/commit/db543b0cc13ed3f56f1bffda04707fbe2a8c7ab5

## [v11.8.0](https://github.com/laravel/passport/compare/v11.7.0...v11.8.0) - 2023-02-17

- Move AuthenticationException into the scope of Laravel Passport by @chrispage1 in https://github.com/laravel/passport/pull/1633
- Custom authorization view response by @JonErickson in https://github.com/laravel/passport/pull/1629
- Fix deprecated $dates property by @TonyWong9527 in https://github.com/laravel/passport/pull/1636

## [v11.7.0](https://github.com/laravel/passport/compare/v11.6.1...v11.7.0) - 2023-02-08

### Added

- Add support for `EncryptCookies` middleware by @axlon in https://github.com/laravel/passport/pull/1628

## [v11.6.1](https://github.com/laravel/passport/compare/v11.6.0...v11.6.1) - 2023-02-03

### Changed

- Indicate current token can be `TransientToken` by @axlon in https://github.com/laravel/passport/pull/1627

## [v11.6.0](https://github.com/laravel/passport/compare/v11.5.1...v11.6.0) - 2023-01-31

### Changed

- Update ClientCommand.php's user_id description by @Smoggert in https://github.com/laravel/passport/pull/1619
- Get model PK instead of forcibly id column by @lucaspanik in https://github.com/laravel/passport/pull/1626

### Fixed

- Fix doc block for `withAccessToken()` by @axlon in https://github.com/laravel/passport/pull/1620

## [v11.5.1](https://github.com/laravel/passport/compare/v11.5.0...v11.5.1) - 2023-01-16

### Fixed

- Get authenticated user from the guard by @hafezdivandari in https://github.com/laravel/passport/pull/1617

## [v11.5.0](https://github.com/laravel/passport/compare/v11.4.0...v11.5.0) - 2023-01-09

### Added

- Laravel v10 Support by @driesvints in https://github.com/laravel/passport/pull/1615

## [v11.4.0](https://github.com/laravel/passport/compare/v11.3.1...v11.4.0) - 2023-01-03

### Changed

- Uses PHP Native Type Declarations 🐘 by @nunomaduro in https://github.com/laravel/passport/pull/1594

## [v11.3.1](https://github.com/laravel/passport/compare/v11.3.0...v11.3.1) - 2022-12-02

### Changed

- Add auth guard to routes by @hafezdivandari in https://github.com/laravel/passport/pull/1603

## [v11.3.0](https://github.com/laravel/passport/compare/v11.2.1...v11.3.0) - 2022-10-22

### Added

- Support prompting login when redirecting for authorization by @hafezdivandari in https://github.com/laravel/passport/pull/1577

### Changed

- Update PurgeCommand.php by @fatoskurtishi in https://github.com/laravel/passport/pull/1586
- Fix ClientRepository doc blocks by @axlon in https://github.com/laravel/passport/pull/1587
- Update docblock by @mnabialek in https://github.com/laravel/passport/pull/1588

## [v11.2.1](https://github.com/laravel/passport/compare/v11.2.0...v11.2.1) - 2022-09-29

### Fixed

- Improve token guard return type by @axlon in https://github.com/laravel/passport/pull/1579

## [v11.2.0](https://github.com/laravel/passport/compare/v11.1.0...v11.2.0) - 2022-09-07

### Changed

- Let OAuth2 server handle the denying response by @hafezdivandari in https://github.com/laravel/passport/pull/1572

## [v11.1.0](https://github.com/laravel/passport/compare/v11.0.1...v11.1.0) - 2022-09-05

### Added

- Support prompting re-consent when redirecting for authorization by @hafezdivandari in https://github.com/laravel/passport/pull/1567
- Support disabling prompt when redirecting for authorization by @hafezdivandari in https://github.com/laravel/passport/pull/1569

## [v11.0.1](https://github.com/laravel/passport/compare/v11.0.0...v11.0.1) - 2022-08-29

### Changed

- Custom days and hours to passport purge command by @rubengg86 in https://github.com/laravel/passport/pull/1563
- Allow for bootstrapping without loading routes by @axlon in https://github.com/laravel/passport/pull/1564

## [v11.0.0](https://github.com/laravel/passport/compare/v10.4.1...v11.0.0) - 2022-08-19

### Added

- Allow authenticated client to be retrieved from the guard by @axlon in https://github.com/laravel/passport/pull/1508

### Changed

- Revert model DB connection customization by @driesvints in https://github.com/laravel/passport/pull/1412
- Allow timestamps on Token model by @driesvints in https://github.com/laravel/passport/pull/1425
- Improve authenticateViaBearerToken() performance by @alecpl in https://github.com/laravel/passport/pull/1447
- Refactor routes to dedicated file by @driesvints in https://github.com/laravel/passport/pull/1464

### Fixed

- Stub client on guard when calling Passport::actingAsClient() by @axlon in https://github.com/laravel/passport/pull/1519
- Fix scope inheritance when using Passport::actingAs() by @axlon in https://github.com/laravel/passport/pull/1551

### Removed

- Drop PHP 7.x and Laravel v8 by @driesvints in https://github.com/laravel/passport/pull/1558
- Remove deprecated properties by @driesvints in https://github.com/laravel/passport/pull/1560
- Remove deprecated functionality and simplify some feature tests by @driesvints in https://github.com/laravel/passport/pull/1559

## [v10.4.1](https://github.com/laravel/passport/compare/v10.4.0...v10.4.1) - 2022-04-16

### Changed

- Add new URI Rule to validate URI and use it to RedirectRule. by @victorbalssa in https://github.com/laravel/passport/pull/1544

## [v10.4.0](https://github.com/laravel/passport/compare/v10.3.3...v10.4.0) - 2022-03-30

### Changed

- Upgrade firebase/php-jwt to ^6.0 by @prufrock in https://github.com/laravel/passport/pull/1538

## [v10.3.3](https://github.com/laravel/passport/compare/v10.3.2...v10.3.3) - 2022-03-08

### Changed

- Use anonymous migrations by @mmachatschek in https://github.com/laravel/passport/pull/1531

## [v10.3.2](https://github.com/laravel/passport/compare/v10.3.1...v10.3.2) - 2022-02-22

### Fixed

- Fix Faker deprecations by @X-Coder264 in https://github.com/laravel/passport/pull/1530

## [v10.3.1 (2022-01-25)](https://github.com/laravel/passport/compare/v10.3.0...v10.3.1)

### Changed

- Allow to use custom authorization server response ([#1521](https://github.com/laravel/passport/pull/1521))

## [v10.3.0 (2022-01-12)](https://github.com/laravel/passport/compare/v10.2.2...v10.3.0)

### Changed

- Laravel 9 Support ([#1516](https://github.com/laravel/passport/pull/1516))

## [v10.2.2 (2021-12-07)](https://github.com/laravel/passport/compare/v10.2.1...v10.2.2)

### Fixed

- Fix jsonSerialize PHP 8.1 issue ([#1512](https://github.com/laravel/passport/pull/1512))

## [v10.2.1 (2021-12-07)](https://github.com/laravel/passport/compare/v10.2.0...v10.2.1)

### Fixed

- Fix `str_replace` error when third parameter ($subject) is null ([#1511](https://github.com/laravel/passport/pull/1511))

## [v10.2.0 (2021-11-02)](https://github.com/laravel/passport/compare/v10.1.4...v10.2.0)

### Added

- Add custom encryption key for JWT tokens ([#1501](https://github.com/laravel/passport/pull/1501))

### Changed

- Refactor expiry dates to intervals ([#1500](https://github.com/laravel/passport/pull/1500))

## [v10.1.4 (2021-10-19)](https://github.com/laravel/passport/compare/v10.1.3...v10.1.4)

### Fixed

- Ensure client model factory always creates models with a primary key ([#1492](https://github.com/laravel/passport/pull/1492)

## [v10.1.3 (2021-04-06)](https://github.com/laravel/passport/compare/v10.1.2...v10.1.3)

### Changed

- Use app helper ([3d1e6bb](https://github.com/laravel/passport/commit/3d1e6bbdedf71efb147f3b5205259e8b20c2e6ad))

### Fixed

- Fix binding ([e3478de](https://github.com/laravel/passport/commit/e3478dedd938671b7598239cc8554f77de9ab9c7))

## [v10.1.2 (2021-03-02)](https://github.com/laravel/passport/compare/v10.1.1...v10.1.2)

### Fixed

- Backport phpseclib v2 ([#1418](https://github.com/laravel/passport/pull/1418))

## [v10.1.1 (2021-02-23)](https://github.com/laravel/passport/compare/v10.1.0...v10.1.1)

### Changed

- Update to phpseclib v3 ([#1410](https://github.com/laravel/passport/pull/1410))

## [v10.1.0 (2020-11-26)](https://github.com/laravel/passport/compare/v10.0.1...v10.1.0)

### Added

- PHP 8 Support ([#1373](https://github.com/laravel/passport/pull/1373))

### Removed

- Remove Vue components ([#1352](https://github.com/laravel/passport/pull/1352))

## [v10.0.1 (2020-09-15)](https://github.com/laravel/passport/compare/v10.0.0...v10.0.1)

### Fixed

- Use newFactory to properly reference factory ([#1349](https://github.com/laravel/passport/pull/1349))

## [v10.0.0 (2020-09-08)](https://github.com/laravel/passport/compare/v9.3.2...v10.0.0)

### Added

- Support Laravel 8 & drop PHP 7.2 support ([#1336](https://github.com/laravel/passport/pull/1336))

### Changed

- `forceFill` new auth code attributes ([#1266](https://github.com/laravel/passport/pull/1266))
- Use only one PSR 7 implementation ([#1330](https://github.com/laravel/passport/pull/1330))

### Removed

- Remove old static personal client methods ([#1325](https://github.com/laravel/passport/pull/1325))
- Remove Guzzle dependency ([#1327](https://github.com/laravel/passport/pull/1327))

## [v9.3.2 (2020-07-27)](https://github.com/laravel/passport/compare/v9.3.1...v9.3.2)

### Fixes

- Fix cookie handling for security release ([#1322](https://github.com/laravel/passport/pull/1322), [75f1ad2](https://github.com/laravel/passport/commit/75f1ad218ddf4500f2beb9e5c2fb186530e8ddb6))

## [v9.3.1 (2020-07-21)](https://github.com/laravel/passport/compare/v9.3.0...v9.3.1)

### Fixed

- Use custom models in purge command if set ([#1316](https://github.com/laravel/passport/pull/1316))
- Apply table responsive on table class ([#1318](https://github.com/laravel/passport/pull/1318))

## [v9.3.0 (2020-06-30)](https://github.com/laravel/passport/compare/v9.2.2...v9.3.0)

### Added

- Guzzle 7 support ([#1311](https://github.com/laravel/passport/pull/1311))

## [v9.2.2 (2020-06-25)](https://github.com/laravel/passport/compare/v9.2.1...v9.2.2)

### Fixed

- Fix maxlength for token names ([#1300](https://github.com/laravel/passport/pull/1300))
- Improve `passport:install` command ([#1294](https://github.com/laravel/passport/pull/1294))

## [v9.2.1 (2020-05-14)](https://github.com/laravel/passport/compare/v9.2.0...v9.2.1)

### Fixed

- Fix actingAsClient token relation ([#1268](https://github.com/laravel/passport/pull/1268))
- Fix HashCommand ([bedf02c](https://github.com/laravel/passport/commit/bedf02c8bb8fb9ca373e34f0ceefb2e8c5bf006b))

## [v9.2.0 (2020-05-12](https://github.com/laravel/passport/compare/v9.1.0...v9.2.0)

### Added

- Allow to change Models database connection ([#1255](https://github.com/laravel/passport/pull/1255), [7ab3bdb](https://github.com/laravel/passport/commit/7ab3bdbdb9bf162f2da9d8c445523dc63c862248))

### Fixed

- Nonstandard ID in the token's relationship with the user ([#1267](https://github.com/laravel/passport/pull/1267))

## [v9.1.0 (2020-05-08](https://github.com/laravel/passport/compare/v9.0.1...v9.1.0)

### Added

- Implement secret modal ([#1258](https://github.com/laravel/passport/pull/1258))
- Warn about one-time-hashed-secret ([#1259](https://github.com/laravel/passport/pull/1259))
- Add force option to hash command ([#1251](https://github.com/laravel/passport/pull/1251))

### Fixed

- Implement personal access client config ([#1260](https://github.com/laravel/passport/pull/1260))

## [v9.0.1 (2020-05-06)](https://github.com/laravel/passport/compare/v9.0.0...v9.0.1)

### Fixed

- Fix displaying secret in Vue component ([#1244](https://github.com/laravel/passport/pull/1244))
- Moved provider check to bearer token only ([#1246](https://github.com/laravel/passport/pull/1246))
- Fix create client call ([aff9d09](https://github.com/laravel/passport/commit/aff9d0933737354d04df98cfc431fa20309be03a))

## [v9.0.0 (2020-05-05)](https://github.com/laravel/passport/compare/v8.5.0...v9.0.0)

### Added

- Allow client credentials secret to be hashed ([#1145](https://github.com/laravel/passport/pull/1145), [ccbcfeb](https://github.com/laravel/passport/commit/ccbcfeb5301e8f757395ba0e43980615acf4385e), [1c40ae0](https://github.com/laravel/passport/commit/1c40ae07503aeb23173d48f3a6e5757cafcfd71b))
- Implement `passport:hash` command ([#1238](https://github.com/laravel/passport/pull/1238))
- Initial support for multiple providers ([#1220](https://github.com/laravel/passport/pull/1220))

### Changed

- Client credentials middleware should allow any valid client ([#1132](https://github.com/laravel/passport/pull/1132))
- Switch from `getKey()` to `getAuthIdentifier()` to match Laravel core ([#1134](https://github.com/laravel/passport/pull/1134))
- Use Hasher interface instead of HashManager ([#1157](https://github.com/laravel/passport/pull/1157))
- Bump league server dependency ([#1237](https://github.com/laravel/passport/pull/1237))

### Removed

- Remove deprecated functionality ([#1235](https://github.com/laravel/passport/pull/1235))
- Drop support for old JWT versions ([#1236](https://github.com/laravel/passport/pull/1236))

## [v8.5.0 (2020-05-05)](https://github.com/laravel/passport/compare/v8.4.4...v8.5.0)

### Added

- Automatic configuration of client UUIDs ([#1231](https://github.com/laravel/passport/pull/1231))

## [v8.4.4 (2020-04-21)](https://github.com/laravel/passport/compare/v8.4.3...v8.4.4)

### Fixed

- Fix 500 Internal Server Error response ([#1222](https://github.com/laravel/passport/pull/1222))

## [v8.4.3 (2020-03-31)](https://github.com/laravel/passport/compare/v8.4.2...v8.4.3)

### Fixed

- Fix resolveInheritedScopes ([#1207](https://github.com/laravel/passport/pull/1207))

## [v8.4.2 (2020-03-24)](https://github.com/laravel/passport/compare/v8.4.1...v8.4.2)

### Fixed

- `mergeConfigFrom` already checked if app is running with config cached ([#1205](https://github.com/laravel/passport/pull/1205))

## [v8.4.1 (2020-03-04)](https://github.com/laravel/passport/compare/v8.4.0...v8.4.1)

### Fixed

- Forget session keys on invalid match ([#1192](https://github.com/laravel/passport/pull/1192))
- Update dependencies for PSR request ([#1201](https://github.com/laravel/passport/pull/1201))

## [v8.4.0 (2020-02-12)](https://github.com/laravel/passport/compare/v8.3.1...v8.4.0)

### Changed

- Implement auth token for access requests ([#1188](https://github.com/laravel/passport/pull/1188))

### Fixed

- Revoke refresh tokens when auth tokens get revoked ([#1186](https://github.com/laravel/passport/pull/1186))

## [v8.3.1 (2020-01-29)](https://github.com/laravel/passport/compare/v8.3.0...v8.3.1)

### Fixed

- Remove foreign keys ([20e9b66](https://github.com/laravel/passport/commit/20e9b66fcd003ba41301fc5de23b9892e307051a))

## [v8.3.0 (2020-01-28)](https://github.com/laravel/passport/compare/v8.2.0...v8.3.0)

### Added

- Add a Passport Client factory to Passport publishing ([#1171](https://github.com/laravel/passport/pull/1171))

### Changed

- Use bigIncrements and indexes on relationships ([#1169](https://github.com/laravel/passport/pull/1169), [140a693](https://github.com/laravel/passport/commit/140a693a079f5611b3342360cde00b10e94162c1))

## [v8.2.0 (2020-01-07)](https://github.com/laravel/passport/compare/v8.1.0...v8.2.0)

### Added

- Update ClientCommand to support public clients ([#1151](https://github.com/laravel/passport/pull/1151))
- Purge Command for revoked and/or expired tokens and auth codes ([#1159](https://github.com/laravel/passport/pull/1159), [6c1ea42](https://github.com/laravel/passport/commit/6c1ea42e66100b15ecad89b0e1c5ccaa12b4331b))

### Changed

- Replace deprecated package and namespaces ([#1158](https://github.com/laravel/passport/pull/1158))

## [v8.1.0 (2019-12-30)](https://github.com/laravel/passport/compare/v8.0.2...v8.1.0)

### Added

- Allow access to HTTP response status code on OAuthServerException ([#1148](https://github.com/laravel/passport/pull/1148))
- Modify UserRepository to check for 'findAndValidateForPassport' method ([#1144](https://github.com/laravel/passport/pull/1144))

## [v8.0.2 (2019-11-26)](https://github.com/laravel/passport/compare/v8.0.1...v8.0.2)

### Changed

- Add abstract CheckCredentials middleware and allows to create ([#1127](https://github.com/laravel/passport/pull/1127))

## [v8.0.1 (2019-11-19)](https://github.com/laravel/passport/compare/v8.0.0...v8.0.1)

### Fixed

- Fix `actingAsClient` testing method ([#1119](https://github.com/laravel/passport/pull/1119))

## [v8.0.0 (2019-10-29)](https://github.com/laravel/passport/compare/v7.5.1...v8.0.0)

### Added

- Add ability to customize the `RefreshToken` ([#966](https://github.com/laravel/passport/pull/966))
- Add support for "public" clients ([#1065](https://github.com/laravel/passport/pull/1065))

### Changed

- Rework HandlesOAuthErrors trait to middleware ([#937](https://github.com/laravel/passport/pull/937))
- Use a renderable exception for OAuth errors ([#1066](https://github.com/laravel/passport/pull/1066))
- Use diactoros 2.0 and psr-http-factory ([aadf603](https://github.com/laravel/passport/commit/aadf603c1f45cfa4bbf954bfc3abc30cdd572683))
- Replaced helpers with Blade directives ([#939](https://github.com/laravel/passport/pull/939))
- Use caret for constraints ([d906804](https://github.com/laravel/passport/commit/d906804c2faccca0333801eccfbf6c2fa5afbaee))
- Dropped support for Laravel 5.8 ([654cc09](https://github.com/laravel/passport/commit/654cc09b06b600c5629497aa2567be44c285d113))
- Dropped support for PHP 7.1 ([3c830ac](https://github.com/laravel/passport/commit/3c830accaa1feefdeda0038b3d684cf4c80a0c52))
- Upgrade to league/oauth2-server 8.0 ([97e3026](https://github.com/laravel/passport/commit/97e3026790d953d7a67fe487e30775cd995e93df))

### Fixed

- Fix exception will thrown if token belongs to first party clients ([#1040](https://github.com/laravel/passport/pull/1040))
- Fix auth codes table customization ([#1044](https://github.com/laravel/passport/pull/1044))
- Add key type to refresh token model ([e400c2b](https://github.com/laravel/passport/commit/e400c2b665f66b5669e792e42b6d1479cff23df7))

## [v7.5.1 (2019-10-08)](https://github.com/laravel/passport/compare/v7.5.0...v7.5.1)

### Fixed

- Cast returned client identifier value to string ([#1091](https://github.com/laravel/passport/pull/1091))

## [v7.5.0 (2019-09-24)](https://github.com/laravel/passport/compare/v7.4.1...v7.5.0)

### Added

- Add `actingAsClient` method for tests ([#1083](https://github.com/laravel/passport/pull/1083))

## [v7.4.1 (2019-09-10)](https://github.com/laravel/passport/compare/v7.4.0...v7.4.1)

### Fixed

- Fixed key types for models ([#1078](https://github.com/laravel/passport/pull/1078), [a9a885d3](https://github.com/laravel/passport/commit/a9a885d3c2344ec133ed42a0268e503a76810982))

## [v7.4.0 (2019-08-20)](https://github.com/laravel/passport/compare/v7.3.5...v7.4.0)

### Added

- Let Passport support inherited parent scopes ([#1068](https://github.com/laravel/passport/pull/1068))
- Accept requests with the encrypted X-XSRF-TOKEN HTTP header ([#1069](https://github.com/laravel/passport/pull/1069))

## [v7.3.5 (2019-08-06)](https://github.com/laravel/passport/compare/v7.3.4...v7.3.5)

### Fixed

- Use `bigInteger` column type for `user_id` columns ([#1057](https://github.com/laravel/passport/pull/1057))

## [v7.3.4 (2019-07-30)](https://github.com/laravel/passport/compare/v7.3.3...v7.3.4)

### Changed

- Remove old 5.9 constraints ([58eb99c](https://github.com/laravel/passport/commit/58eb99cac0668ba61f3c9dc03694848f0ac7035a))

## [v7.3.3 (2019-07-29)](https://github.com/laravel/passport/compare/v7.3.2...v7.3.3)

### Changed

- Update version constraints for Laravel 6.0 ([609b5e8](https://github.com/laravel/passport/commit/609b5e829bf65dbeffb83dc8c324275fe0ebf30c))

## [v7.3.2 (2019-07-11)](https://github.com/laravel/passport/compare/v7.3.1...v7.3.2)

### Fixed

- Merge default Passport configuration ([#1039](https://github.com/laravel/passport/pull/1039), [e260c86](https://github.com/laravel/passport/commit/e260c865c218f00e4ad0c445dc45852e254d60c7))

## [v7.3.1 (2019-07-02)](https://github.com/laravel/passport/compare/v7.3.0...v7.3.1)

### Changed

- Change server property type in `CheckClientCredentialForAnyScope` ([#1034](https://github.com/laravel/passport/pull/1034))

## [v7.3.0 (2019-05-28)](https://github.com/laravel/passport/compare/v7.2.2...v7.3.0)

### Added

- Allow first party clients to skip the authorization prompt ([#1022](https://github.com/laravel/passport/pull/1022))

### Fixed

- Fix AccessToken docblock ([#996](https://github.com/laravel/passport/pull/996))

## [v7.2.2 (2019-03-13)](https://github.com/laravel/passport/compare/v7.2.1...v7.2.2)

### Fixed

- Allow installs of zend-diactoros 2 ([c0c3fca](https://github.com/laravel/passport/commit/c0c3fca80d8f5af90dcbf65e62bdd1abee9ac25d))

## [v7.2.1 (2019-03-12)](https://github.com/laravel/passport/compare/v7.2.0...v7.2.1)

### Fixed

- Change `wasRecentlyCreated` to `false` ([#979](https://github.com/laravel/passport/pull/979))

## [v7.2.0 (2019-02-14)](https://github.com/laravel/passport/compare/v7.1.0...v7.2.0)

### Changed

- Changed the way to get action path from `url()` to `route()` ([#950](https://github.com/laravel/passport/pull/950))
- Allow `'*'` scope to be used with Client Credentials ([#949](https://github.com/laravel/passport/pull/949))

### Fixed

- Replace `fire()` with `dispatch()` ([#952](https://github.com/laravel/passport/pull/952))

## [v7.1.0 (2019-01-22)](https://github.com/laravel/passport/compare/v7.0.5...v7.1.0)

### Added

- Added `redirect_uri` and `user_id` options to cli ([#921](https://github.com/laravel/passport/pull/921), [8b8570c](https://github.com/laravel/passport/commit/8b8570cc297ac7216d8f8caebb78a1e916093458))
- Add `ext-json` dependency ([#940](https://github.com/laravel/passport/pull/940))

### Changed

- Make name an optional question ([#926](https://github.com/laravel/passport/pull/926))

### Fixed

- Do not auto increment `AuthCode` ID ([#929](https://github.com/laravel/passport/pull/929))
- Allow multiple redirects when creating clients ([#928](https://github.com/laravel/passport/pull/928))
- Add responses for destroy methods ([#942](https://github.com/laravel/passport/pull/942))

## [v7.0.5 (2019-01-02)](https://github.com/laravel/passport/compare/v7.0.4...v7.0.5)

### Fixed

- Rename property ([#920](https://github.com/laravel/passport/pull/920))

## [v7.0.4 (2018-12-31)](https://github.com/laravel/passport/compare/v7.0.3...v7.0.4)

### Added

- Add middleware CheckClientCredentialsForAnyScope ([#855](https://github.com/laravel/passport/pull/855))
- Support a default scope when no scope was requested by the client ([#879](https://github.com/laravel/passport/pull/879))
- Allow setting expiration of personal access tokens ([#919](https://github.com/laravel/passport/pull/919))

### Changed

- Change auth code table to the model's table ([#865](https://github.com/laravel/passport/pull/865))
- Made whereRevoked consistent ([#868](https://github.com/laravel/passport/pull/868))
- Use unsignedInteger column type for `client_id` columns ([47f0021](https://github.com/laravel/passport/commit/47f00212c2f9b26ef6b90444facb8d8178b7dae6))

### Fixed

- Prevent passing empty string variable to retrieveById method ([#861](https://github.com/laravel/passport/pull/861))

## [v7.0.3 (2018-10-22)](https://github.com/laravel/passport/compare/v7.0.2...v7.0.3)

### Added

- Add names to routes for re-usability ([#846](https://github.com/laravel/passport/pull/846))
- Add user relationship to client model ([#851](https://github.com/laravel/passport/pull/851), [3213be8](https://github.com/laravel/passport/commit/3213be8c7c449037d1e5507f9b5ef1fb3ddb16a2))
- Add the ability to retrieve current client ([#854](https://github.com/laravel/passport/pull/854))

### Fixed

- Fix migrations tag publish ([#832](https://github.com/laravel/passport/pull/832))

## [v7.0.2 (2018-09-25)](https://github.com/laravel/passport/compare/v7.0.1...v7.0.2)

### Changed

- `Authcode` model is now used for persisting new authcodes ([#808](https://github.com/laravel/passport/pull/808))
- `resources/assets` directory was flattened ([#813](https://github.com/laravel/passport/pull/813))

### Fixed

- Personal client exception ([#831](https://github.com/laravel/passport/pull/831), [7bb53d1](https://github.com/laravel/passport/commit/7bb53d1ae4f8f375cc9461d232053958740002da))

## [v7.0.1 (2018-08-13)](https://github.com/laravel/passport/compare/v7.0.0...v7.0.1)

### Added

- Add option to enable cookie serialization ([9012496](https://github.com/laravel/passport/commit/90124969cdd4ff39d4cd5a608c23bbe16e772f7e))

## [v7.0.0 (2018-08-13)](https://github.com/laravel/passport/compare/v6.0.7...v7.0.0)

### Changed

- Don't serialize by default ([29e9d53](https://github.com/laravel/passport/commit/29e9d5312f3b11381f1fd472bde1fbbd73122cf1))
