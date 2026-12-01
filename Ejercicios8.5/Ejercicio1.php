<?php

const fs = require("fs");

function escribirTresNumeros (num1, num2, num3) {
  
    fs.writeFileSync("datosEjercicios.txt", num1 + "\n" + num2 + "\n" + num3);

}

escribirTresNumeros(2, 80, 4);


?>