<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    {{-- inizio nav --}}
    <nav class="navbar navbar-expand-lg bg-dark-subtle">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" aria-current="page" href="{{ route('homepage') }}">Home</a>
                    <a class="nav-link" href="{{ route('chi.siamo') }}">Chi siamo</a>
                    <a class="nav-link" href="{{ route('service') }}">Servizi</a>

                </div>
            </div>
    </nav>
    {{-- fine nav --}}


    <div class="container-fluid">
        <div class="row justify-content-center bg-secondary bg-gradient">
            <div class="col-12 py-3">
                <h1 class="text-center">Halo blog</h1>
                <h3 class="text-center">il codice degli Spartan</h3>
                <h4 class="text-center py-5">Ti trovi nella pagina dedicata a {{ $serviziox['tipo'] }}</h4>

                <div class="row h-100 row justify-content-center bg-secondary">


                    <div class="col-12 col-md-6">

                        {{-- non capisco perche non funziona !!! --}}
                        {{-- <img src="{{ $serviziox['img'] }}" class="img-fluid" alt="immagine servizio"> --}}

                        
                        <img src="https://picsum.photos/400" class="img-fluid" alt="immagine servizio">
                    </div>

                    <div class="col-12 col-md-6">
                        <h3>{{ $serviziox['category'] }}</h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Adipisci quidem ducimus itaque
                            deserunt aut possimus cupiditate, delectus laudantium eligendi esse, incidunt perferendis
                            eos, perspiciatis rem fugit illo aperiam consequatur nihil.</p>
                    </div>

                </div>



            </div>
        </div>





    </div>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
