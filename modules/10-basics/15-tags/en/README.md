## Why use tags

For the **interpreter**, the program that executes code, to treat your code as PHP, the code starts with the opening tag `<?php`. Its pair, the closing tag `?>`, is not always needed. If a file contains only PHP code, the closing tag is left out. PHP allows this, and PHP programmers have agreed not to write the closing tag in such files. We will get to know the code style rules later, in the lesson about the linter. The closing tag is needed when PHP code is embedded in other text, for example when building web pages. Then one file can contain several pairs of tags.
