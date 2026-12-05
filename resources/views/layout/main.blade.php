<!DOCTYPE html>
<html lang="fr">
@include('component.head')
<body>

<div class="dashboard">

<!-- SIDEBAR -->
@include('component.sidebar')

<!-- MAIN -->
<main class="main">

    <!-- HEADER -->
    @include('component.header')

    @yield('content')

</main>
</div>

</body>
</html>