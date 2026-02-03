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
                <h4 class="text-center py-5">Chi Siamo</h4>


            </div>
        </div>



        <div class="row justify-content-center bg-secondary bg-gradient vh-100">

            {{-- @dd($service) --}}

            @foreach ($personaggi as $ele)
                <div class="col-12 col-md-3 py-3">
                    <div class="card mx-auto mt-5 " style="width: 18rem;">
                        <img src="{{ $ele['img'] }}" class="card-img-top img-fluid card-service"
                            alt="immagine servizio">
                        <div class="carta-corpo text-center">
                            <h5 class="titolo-carta mt-3">{{ $ele['name'] }}</h5>
                            <biforcare class="carta-testo">  </biforcare>
                            <h6> {{ $ele['ruolo'] }} </h6>
                            {{-- rotta parametrica -> vedi segnaposto su web.php e parametro in ServiziController.php --}}
                            
                            <a href="{{route('chi.siamo.detail' , ['id' => $ele['id']])}}"
                                class="btn btn-secondary my-3 btn-custom">Vai al Personaggio</a>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>



    </div>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
