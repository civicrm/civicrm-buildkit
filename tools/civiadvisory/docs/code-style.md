# Code Style

Guidelines for writing code in this project:

* Implement with PHP. Be compatible with PHP 8.1-8.6.
* Use `symfony/console`
* Common singletons should be accessible in a top-level facade-class (eg `CiviAdvisory::log()->info(...)`)
* Each validation rule should be a distinct class.
* Each schema definition should have a distinct class -- and should list the relevant validation-rules.
* To facilitate unit-testing and education, provide an `examples/` folder with several `*.md` and `*.json` examples.
