
Implementa la función `isLeapYear()`, que determina si un año es bisiesto o no. Un año es bisiesto si es divisible (es decir, no tiene residuo) por 400 o si es divisible por 4 y no es divisible por 100. Como puedes ver, toda la lógica necesaria ya está incluida en la definición, solo falta convertirla en código:

```php
<?php

isLeapYear(2018); // false
isLeapYear(2017); // false
isLeapYear(2016); // true
```

Hay varias condiciones porque la Tierra da la vuelta al Sol en unos 365 días, 5 horas y 49 minutos. En cuatro años las horas sobrantes suman casi un día completo, por eso a cada cuarto año se le añade un día. Faltan unos 45 minutos para completar el día, y en 400 años se acumulan tres días de más. Los eliminan los años divisibles por 100 que no son divisibles por 400. Por eso 1900 fue un año común y 2000 fue bisiesto.

Puedes verificar la divisibilidad de la siguiente manera:

```php
<?php

// % - devuelve el residuo de la división del operando izquierdo por el operando derecho
// Verifica si number es divisible por 10
$number % 10 === 0
// Verifica si number no es divisible por 10
$number % 10 !== 0
```
