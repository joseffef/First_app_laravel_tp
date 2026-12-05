<aside class="sidebar" id="sidebar">

    <h2 class="logo">
        <i class="fas fa-cube"></i> AdminPro
    </h2>

    <ul class="menu">

        <li class="{{ request()->is('/') ? 'active' : '' }}">
            <a href="{{ url('/') }}">
                <i class="fas fa-chart-pie"></i> Welcome
            </a>
        </li>

        <li class="{{ request()->is('about') ? 'active' : '' }}">
            <a href="{{ url('/about') }}">
                <i class="fas fa-users"></i> About
            </a>
        </li>

        <li class="{{ request()->is('contact') ? 'active' : '' }}">
            <a href="{{ url('/contact') }}">
                <i class="fas fa-envelope"></i> Contacts
            </a>
        </li>

        <li class="{{ request()->is('parametre') ? 'active' : '' }}">
            <a href="{{ url('/parametre') }}">
                <i class="fas fa-cog"></i> Paramètres
            </a>
        </li>

    </ul>

</aside>