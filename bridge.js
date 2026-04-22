
 
  
  function cyclic(acction, entrys, iteraciones){
    
    return fetch("php_cyclic/manager/orquester.php", {
     
      method: "POST",
      body: `{
        "acction":"${acction}",
        "iteraciones":"${iteraciones}",
        "entrys":[${entrys}]
      }`
      
    })
    .then(res => res.text())
    .then(r => {
      
      return r;
      
    });
    
  }
  
  
  
  
  
  
  
  //>>>>>>>>>>>>>>>>>>>>>
  //formatear resultados
  function borrarSalidas(){
    
    cyclic('outputs', "");
    
  }
  
  borrarSalidas();
  
  
  
  
  
  
  
  
  
  
  //>>>>>>>>>>>>>>>>>>>>>
  //formatear parametros
  async function formatearParametros(){
    
    return await cyclic('formatear', "");
    
  }
  
  //(async () => alert(await formatearParametros()))();
  
  
  
  
  
  //>>>>>>>>>>>>>>>>>>>>>
  // propagacion adelante
  let iteraciones = 0;
  async function forward(entrys){
    
    iteraciones++;
    
    return await cyclic('forward', entrys, iteraciones);
    
  }
  
  //let entrys = [1,0,1,0,1,0,0,0,-1];
  //(async () => alert(await forward(entrys)))();
  
  
  
  
  
  //>>>>>>>>>>>>>>>>>>>>>
  // propagacion atras
  async function backProp(entrys){
    
    let respuesta = await cyclic('backPropagation', entrys);
    
    if(respuesta == 1){
      
      borrarSalidas();
      return true;
      
    }else{
      
      return respuesta;
      
    }
    

    
  }
  
  //let respuestaEsp = [1,0,1,0,1,0,0,0,-1];
  //(async () => alert(await backProp(respuestaEsp)))();
  
  
  
  
  
  //>>>>>>>>>>>>>>>>>>>>>
  
  
  /* Ejemplo de uso:
    
    Deves crear las entradas 
    equivalente a los pesos 
    que diseñaste en el config
    por ejemplo para: 
      "entradas":[9, 18] 
    en tu archivo config debes
    tener tambien 9 entradas
    en formato array, asi:
      
      entrys = [1,0,1,0,1,0,0,0,-1];
      
    y debes llamarlo desde una
    funcion asincrona ya que 
    la red debuelve una promesa
    asi:
      
      (async () => alert(await forward(entrys)))();
      
    o si prefieres asi:
      
      async function miFct(){
        
        salida = await forward(entrys);
        
      }
      
    pero debe ser asincrona.
    
  */
  
 

