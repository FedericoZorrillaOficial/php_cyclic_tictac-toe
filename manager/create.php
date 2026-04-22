<?php

 
  
  $ruta = dirname(__DIR__, 1) . "/_parametros";
  
  if (!file_exists($ruta)) { mkdir($ruta, 0777, true);}
  
  $dirMapa = dirname(__DIR__, 1) . "/_parametros/mapa.json";
  
  $mapaP = "{ \n \"pesos\":[\n";
  $mapaS = "\n \"sesgos\":[\n";
  
  
  
  
  
  for($c=0; $c < $config['num_capas']; $c++){
   
    
    $ruta = dirname(__DIR__, 1) . "/_parametros/capa_".$c+1;
    if (!file_exists($ruta)) { mkdir($ruta, 0777, true); }
    
    
    for($p=0; $p < $config['partic'][$c]; $p++){
     
      
      $neuronas = $config['neuronas'][$c]/$config['partic'][$c];
      
      
      
      $info = "[\n";
      $sesgos = "[\n";
      for($n=0; $n < $neuronas; $n++){
        
        
        $sesgos .= (random_int(-100, 100)/100);
        $info .= "[";
        
        
        for($e=0; $e < $config['entradas'][$c]; $e++){
          
          $info .= (random_int(-100, 100)/100);
          
          if($e == $config['entradas'][$c]-1){
            
            $info .= "]\n";
          }else{
            $info .= ",";
          }
          
          
          
        }
        
        
        if($n == $neuronas-1){
          
          $sesgos .= "\n]";
          $info .= "]";
        }else{
          $sesgos .= ",";
          $info .= ",";
        }
        
      }
      
      
      file_put_contents($ruta . "/paticion_pesos_" . $p+1 . ".json", $info);
      
      file_put_contents($ruta . "/paticion_sesgos_" .  $p+1 . ".json", $sesgos);
      
      
      $mapaP .= "  \"/_parametros/"."capa_" . ($c+1) . "/paticion_pesos_" . ($p+1) . ".json\"";
      
      $mapaS .= "  \"/_parametros/"."capa_" . ($c+1) . "/paticion_sesgos_" . ($p+1) . ".json\"";
      
      
      if($c == $config['num_capas']-1 && $p == $config['partic'][$c]-1){
        
        $mapaP .= "\n";
        $mapaS .= "\n";
        
      }else{
        
        $mapaP .= ",\n";
        $mapaS .= ",\n";
        
      }
      
    }
    
    
    if($c == $config['num_capas']-1){
      
      $mapaP .= "  ],  " . $mapaS . "  ] \n}";
    }
    
  }
  
  
  file_put_contents($dirMapa, $mapaP);
  
  
  return $mapaP;
  
 

?>