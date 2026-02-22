<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi proyecto Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container-fluid p-5 bg-primary text-white text-center">
  <h1>My First Bootstrap Page</h1>
  <p>Resize this responsive page to see the effect!</p> 
</div>
  
<div class="container mt-5">
  <div class="row">
    @component('_components.card')
      @slot('imagen', asset('assets/img/evnd.jpg'))
      @slot('titulo' , 'EVND')
      @slot('contenido' , 'Entornos Virtuales y Negocios Digitales')
    @endcomponent


    @component('_components.card')
      @slot('imagen', asset('assets/img/merca.jpg'))
      @slot('titulo' , 'MERCA')
      @slot('contenido' , 'Mercadoctenia')
    @endcomponent
   

    @component('_components.card')
    @slot('imagen', asset('assets/img/olce.jpg'))
      @slot('titulo' , 'OLCE')
      @slot('contenido' , 'Operaciones Logisticas y Comercio Exterior')
    @endcomponent


    @component('_components.card')
    @slot('imagen', asset('assets/img/agricultura.jpg'))
      @slot('titulo' , 'ASP')
      @slot('contenido' , 'Agricultura Sostenible y Protegida')
    @endcomponent
  </div>
</div>
</body>
</html>