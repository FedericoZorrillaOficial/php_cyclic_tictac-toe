<?php 

 
  
  //arregla el mapa.json
  function blokeNum(){
   
    
    //cargar configuracion
    $config = json_decode(file_get_contents(dirname(__DIR__, 1) . "/config/config.json"), true);
    
    
    $block = 0;
    
    for ($a = 0; $a < count($config["partic"]); $a++){
      
      $block += $config["partic"][$a];
      
    }
    
    return $block;
    
  }
  
  
  
  
  
  
  function fixMap(){
   
    
    $resultado = "{\n";
    $map = "";
    $cont = 0;
    $numb = 1;
    $block = blokeNum();
    
    $archivo = fopen("outputs/mapa.json", "r");
    
    
    if ($archivo) {
      
      while (($linea = fgets($archivo)) !== false) {
        
        $linea = rtrim($linea, "\n");
        
        $map .= "  \"".$linea."\",\n";
        
        
        if($cont >= $block-1){
          
          $map = rtrim($map, ",\n");
          $resultado .= "  \"iter_". $numb ."\":[\n" . $map . "\n  ],\n";
          $map = "";
          $cont = -1;
          $numb++;
          
        }
        
        $cont++;
        
      }
      
      fclose($archivo);
     
      $resultado = rtrim($resultado, ",\n");
      $resultado .= "\n}";
      
    }
    
    
    file_put_contents("outputs/mapa.json", $resultado);
    
    $resultado = json_decode($resultado, true);
    
    return $resultado;
    
  }
  
  
  
  
  
  
  //>>>>>>>>>>>>>>>>>>
  //completa los datos de salida
  function upDate($dir, $data){
   
    
    $data = json_encode($data);
    
    file_put_contents($dir, $data);
    
  }
  
  
  
  
  
  
  function fixLassCap( $outp_Waited, $dir){
   
    
    $datos = json_decode(file_get_contents(__DIR__ . '/' . $dir), true);
    
    
    $facturas = [];
    
    for ($e = 0; $e < count($datos); $e++){
     
      
      $error = $outp_Waited[$e] - $datos[$e]['salida'];
      
      $datos[$e]['error'] = $error;
      
      $errorLocal = $error * $datos[$e]['derivada'];
      $datos[$e]['error_local'] = $errorLocal;
      
      
      
      
      for ($f =0; $f < count($datos[0]['entrada']); $f++){
        
        if($e == 0){
          
          $facturas[$f] = $datos[$e]['pesos_entrada'][$f] * $errorLocal;
          
        }else{
          
          $facturas[$f] += $datos[$e]['pesos_entrada'][$f] * $errorLocal;
          
        }
        
      }
      
    }
    
    
    upDate($dir, $datos);
    
    
    return $facturas;
    
  }
  
  
  
  
  
  $cont_R = 0;
  function fixCentersCap($lassError, $dir){
   
    
    global $cont_R; 
    $datos = json_decode(file_get_contents(__DIR__ . '/' . $dir), true);
    
    
    for ($r = 0; $r < count($datos); $r++){
      
      
      $datos[$r]["error_propagado"] = $lassError[$cont_R];
      
      $respuesta[$r] = $datos[$r]["derivada"] * $lassError[$cont_R];
      
      $datos[$r]["error_local"] = $respuesta[$r];
      
      $cont_R++;
    }
    
    
    upDate($dir, $datos);
    
    return $respuesta;
    
  }
  
  
  
  
  
  
  function fixOuputs($outp_Waited){
   
    
    global $cont_R; 
    $struct = json_decode(file_get_contents( dirname(__DIR__ , 1) . '/config/config.json'), true)["partic"];
    
    $dir = fixMap();
    
    
    //contar iteraciones
    for($i = count($dir)-1; $i > -1; $i--){
      
      
      
      $key = array_keys($dir)[$i];
      $links = $dir[$key];
      $errorPropagado = [];
      $reEntrada = [];
      
      $cp_cont = count($struct);
      $pt_cont = count($links)-1;
      
      
      //contar capas
      for($c = count($struct)-1; $c > -1; $c--){
        
        //contar particiones
        for($p = $struct[$c]-1; $p > -1; $p--){
          
          
          //arreglar
          if($cp_cont == count($struct)){
           
            
            $errorPropagado = array_merge($errorPropagado, fixLassCap($outp_Waited, $links[$pt_cont]));
            
           
          }else{
           
            
            $errorPropagado = array_merge($errorPropagado, fixCentersCap($reEntrada, $links[$pt_cont]));
            
           
          }
          
          $pt_cont--;
          
        }
        
        $reEntrada = $errorPropagado;
        $errorPropagado = [];
        $cont_R = 0;
        
        $cp_cont--;
        
      }
      
    }
    
    
    return true;
    
  }
  
  
  
  
  
  
  
  
  
  
  function upDateParamt($pesosDir, $sesgosDir, $salidaDir){
    
    
    $salida = json_decode(file_get_contents( __DIR__ . "/" . $salidaDir), true);
    
    $RpDir = dirname(__DIR__, 1) . $pesosDir;
    $pesos = json_decode(file_get_contents($RpDir), true);
    
    $RsDir = dirname(__DIR__, 1) . $sesgosDir;
    $sesgos = json_decode(file_get_contents($RsDir), true);
    
    
    
    for($s = count($salida)-1; $s > -1; $s--){
     
      
      //calibrar sesgos
      $sesgos[$s] = $sesgos[$s] + ($salida[$s]["error_local"] * $salida[$s]["delta"]);
      
      
      //calibrar pesos
      for($p = count($pesos[$s])-1; $p > -1; $p--){
        
        $nuevoPeso = $pesos[$s][$p] + ($salida[$s]["delta"] * $salida[$s]["entrada"][$p] * $salida[$s]["error_local"]);
        
        $pesos[$s][$p] = $nuevoPeso;
        
      }
      
    }
    
    upDate($RpDir, $pesos);
    upDate($RsDir, $sesgos);
    
  }
  
  
  
  
  
  
  
  
  function upgrade($outp_Waited){
   
    
    if(fixOuputs($outp_Waited)){
      
      $map_S = json_decode(file_get_contents( __DIR__  . '/outputs/mapa.json'), true);
      
    }else{return 0;}
    
    
    $map_P = json_decode(file_get_contents( dirname(__DIR__ , 1) . '/_parametros/mapa.json'), true);
    
    
    $keys = array_keys($map_S);
    
    
    //correr corecciones
    for($r = count($map_S)-1; $r > -1; $r--){
     
      
      for($a = count($map_P['pesos'])-1; $a > -1; $a--){
        
        upDateParamt($map_P['pesos'][$a], $map_P['sesgos'][$a], $map_S[$keys[$r]][$a]);
        
      }
      
    }
    
  }
  
  
  
  
  
  upgrade($outp_Waited);
  
  
  
  
  
  
  
 

?>