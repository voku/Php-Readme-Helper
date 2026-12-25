# Changelog

### 0.7.3 (2026-12-25)

- fix: keep the description of a return value or a property whose type is a class, for example `@return \ArrayIterator <p>An iterator.</p>` (lost since 0.7.0)
- fix: class names and template types in parameters no longer get a leading backslash (`\T $value` is `T $value`), as it already was for return types
- fix: signatures and the list of parameters contain `&` and `...` for by-reference and variadic parameters, and no trailing `: ` if the return type is unknown
- fix: the headings of the default templates are code spans, because GitHub removes generic types such as `list<string>` from a heading otherwise, so that the link from the index does not work either. The links stay the same
- fix: throw an exception if no class is found or a class from `$useClasses` does not exist, instead of returning a README with raw placeholders
- the exception for a missing placeholder contains the path of the base file instead of its content

### 0.7.2 (2026-12-25)

- the same code as 0.7.1, published by mistake: use 0.7.3

### 0.7.1 (2026-12-25)

- update "voku/simple-php-code-parser" to "^0.22"

### 0.7.0 (2026-04-24)

- add support for properties documentation (`__properties_list__` / `__properties_index__` template placeholders)
- add support for enum cases documentation (`__enum_cases__` template placeholder)
- add support for traits (treated the same as classes/interfaces)
- add `skipPropertiesWithLeadingUnderscore`, `templateProperty`, and `templateEnumCase` public properties
- add `__properties_index__` anchor ID parameter to `getIndexHtmlTable`
- achieve 100% test coverage

### 0.6.4 (2022-09-01)

- update vendor
- fallback for not detected phpdocs params

### 0.6.3 (2021-10-18)

- update vendor

### 0.6.2 (2020-09-06)

- update vendor + fix BC

### 0.6.1 (2020-08-23)

- fix github links

### 0.6.0 (2020-08-04)

- generate API docs for interfaces in the same way as for classes

### 0.5.1 (2020-07-15)

- fix html-table output

### 0.5.0 (2020-07-15)

- update "voku/simple-php-code-parser"

### 0.4.0 (2020-05-23)

- update "voku/simple-php-code-parser"

### 0.3.0 (2020-05-16)

- added GenerateApi->hideTheFunctionIndex
- fix "href" usage (changed the id from "class-methods" into "voku-php-readme-class-methods")
- use templates (for return types)

### 0.2.0 (2020-05-15)

- "GenerateApi" -> make the template-strings changeable

### 0.1.0 (2020-05-14)

- initial commit