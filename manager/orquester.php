<?php

 
  
  $recept = json_decode(file_get_contents("php://input"), true);
  
  
  
  
  
  //crea los parametros
  function createParameters($config){
   
    
    $param = dirname(__DIR__, 1) . '/_parametros/mapa.json';
    
    
    if(!file_exists($param)){
     
      
      $create = __DIR__ . '/create.php';
      return include $create;
      
      
    }else{
      
      return file_get_contents($param);
      
    }
   
  }
  
  
  
  
  
  //propagar a adelante
  function correrRed($entradas, $iteraciones){
   
    
    //cargar configuracion
    $config = json_decode(file_get_contents(dirname(__DIR__, 1) . '/config/config.json'), true);
    
    
    //obtener parametros
    $dirParamet = createParameters($config);
    
    
    //correr la red neuronal
    $forward = __DIR__ . '/cyclic.php';
    $salida = include $forward;
    
    return json_encode($salida);
    
  }
  
  
  
  
  //depurar entradas
  function lookIt($recept){
    
    if(is_array($recept["entrys"]) && count($recept["entrys"]) != 0){
      
      
      return correrRed($recept["entrys"], $recept['iteraciones']);
      
    }else{
      
      return "error: " . json_encode($recept["entrys"]) . " no es un array valido";
      
    }
    
  }
  
  
  
  
  
  //borrar parametros
  function formatear(){
    
    function borrarR($dir) {
      
      if (!file_exists($dir)) {
        return true;
      }
      
      if (!is_dir($dir)) {
        return unlink($dir);
      }
      
      foreach (scandir($dir) as $item) {
        
        if ($item == '.' || $item == '..') {
          continue;
        }
        
        if (!borrarR($dir . DIRECTORY_SEPARATOR . $item)) {
          return false;
        }
        
      }
      
      return rmdir($dir);
      
    }
    
    
    borrarR('../_parametros');
    
    return "formato completo";
    
  }
  
  
  
  
  
  
  function borrarOutput($dir) {
    
    if (!file_exists($dir)) {
      return true;
    }
    
    if (!is_dir($dir)) {
      return unlink($dir);
    }
    
    foreach (scandir($dir) as $item) {
      
      if ($item == '.' || $item == '..') {
        continue;
      }
      
      if (!borrarOutput($dir . DIRECTORY_SEPARATOR . $item)) {
        return false;
      }
      
    }
    
    return rmdir($dir);
    
  }
  
  
  
  
  
  
  
  function backProp($outp_Waited){
   
    
    //entrenar
    $propagacion = __DIR__ . '/trainer.php';
    $salida = include $propagacion;
    
    
    return $salida;
    
  }
  
  
  
  
  
  
  
  //control de acciones
  switch ($recept["acction"]) {
    
    case "forward":
      
      echo lookIt($recept);
     
    break;
    
    
    case "formatear":
      
      echo formatear();
      
    break;
    
    
    case "outputs":
      
      if (file_exists('outputs')) { 
        
        borrarOutput('outputs');
      }
      
    break;
    
    
    case "backPropagation":
      
      $outp_Waited = $recept["entrys"];
      
      echo backProp($outp_Waited);
      
    break;
    
    
    default:
     
      echo "incorecto: " . $recept["acction"];
    
  }
  
 

?>