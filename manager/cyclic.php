<?php

 
  
  function cargar($dir){
   
    
    //cargar configuracion
    return json_decode(file_get_contents(dirname(__DIR__, 1) . $dir), true);
    
  }
  
  
  
  
  
  
  
  function saver($dir, $info){
   
    
    $info = json_encode($info);
    
    
    $lickDir = "outputs";
    if (!file_exists($lickDir)) { 
      
      mkdir($lickDir, 0777, true);
    }
    
    
    
    for ($d = 0; $d < count($dir); $d++){
      
      if($d >= count($dir)-1){
        
        $lickDir .= "/" . $dir[$d];
        
        
        file_put_contents($lickDir, $info);
        
      }else{
        
        $lickDir .= "/" . $dir[$d];
        
        if (!file_exists($lickDir)) { 
          
          mkdir($lickDir, 0777, true);
        }
        
      }
      
    }
    
    
    
    file_put_contents("outputs/mapa.json", $lickDir . "\n", FILE_APPEND);
    
  }
  
  
  
  
  
  function leakyRelu($sumaP){
   
    
    $respuesta = 0;
    $deri = 0;
    
    if($sumaP > 0){
      
      $respuesta = $sumaP;
      $deri = 1;
      
    } else {
      
      $respuesta = 0.01 * $sumaP;
      $deri = 0.01;
      
    }
    
    
    return [$respuesta, $deri];
    
  }
  
  
  
  
  
  
  function antivacion($funct, $sumaP){
   
    
    $respuesta = [];
    
    
    switch ($funct) {
      
      case "leakyRelu":
        $respuesta = leakyRelu($sumaP);
      break;
      
      
      default:
        echo "Funcion de activacion no registrada";
      break;
      
    }
    
    return $respuesta;
    
  }
  
  
  
  
  
  function neurona($entrada, $pesos, $sesgo, $delta, $funct, $lastCap){
   
    
    $suma = 0;
    for ($x = 0; $x < count($entrada); $x++){
     
      $suma += $entrada[$x] * $pesos[$x];
     
    }
    
    
    $suma += $sesgo;
    $resp = antivacion($funct, $suma);
    
    
    
    if($lastCap){
     
      
      $salida = '{ "salida":' . $resp[0] . ', "pesos_entrada":' . json_encode($pesos) . ', "sesgo":' . $sesgo . ', "entrada":' . json_encode($entrada) . ', "delta":' . $delta . ', "derivada":' . $resp[1] . ', "error":0, "error_local":0 }'; 
      
      
    }else{
     
      
      $salida = '{ "salida":' . $resp[0] . ', "pesos_entrada":' . json_encode($pesos) . ', "sesgo":' . $sesgo . ', "entrada":' . json_encode($entrada) . ', "delta":' . $delta . ', "derivada":' . $resp[1] . ', "error_propagado":0, "error_local":0 }';
      
      
    }
    
    $salida = json_decode($salida, true);
    
    return [$resp[0], $salida];
    
   
  }
  
  
  
  
  
  
  
  
  function iterador($entradas, $dirParamet, $config, $iteraciones){
   
    
    $funct = $config["activacion"];
    $delta = $config["delta"];
    $reEntrada = $entradas;
    $rt = [];
    $gd = [];
    $cont = 0;
    $cron = 0;
    $cont_D = 0;
    $lastCap = false;
    
    
    $dir = json_decode($dirParamet, true);
    
    
    
    //validar entrada
    $widthDor = count(cargar($dir["pesos"][$cont])[0]);
    $widthIn = count($entradas);
    
    if($widthIn >= $widthDor+1){
      return 'la entrada exede el ancho de la puerta';
      
    }
    
    
    
    for($c = 0; $c < $config["num_capas"]; $c++){
     
      
      $salidas = [];
      
      
      if($c >= $config["num_capas"]-1){
        
        $funct = $config["activacion_f"];
        $lastCap = true;
        
      }
      
      
      
      for($p = 0; $p < $config["partic"][$c]; $p++){
       
        
        $pesos = cargar($dir["pesos"][$cont]);
        $sesgos = cargar($dir["sesgos"][$cont]);
        
        $limit = $config["neuronas"][$c]/$config["partic"][$c];
        
        
        
        for($n=0; $n < $limit; $n++){
          
          $salidas[$n] = neurona($reEntrada, $pesos[$n], $sesgos[$n], $delta, $funct, $lastCap);
          
          
          $rt[$cron] = $salidas[$n][0];
          $gd[$cont_D] = $salidas[$n][1];
          
          
          $cron++;
          $cont_D++;
          
        }
        
        
        //guardar datos
        $mapR = ["iteracion_" . $iteraciones, "capa_" . ($c+1), "particion_" . ($p+1) . ".json"];
        
        saver($mapR, $gd);
        $cont_D = 0;
        
        $cont += 1;
        
        
      }
      
      
      $reEntrada = $rt;
      $rt = [];
      $gd = [];
      $cron = 0;
      
    }
    
    
    return $reEntrada;
    
  }
  
  
  
  return iterador($entradas, $dirParamet, $config, $iteraciones);
  
 

?>