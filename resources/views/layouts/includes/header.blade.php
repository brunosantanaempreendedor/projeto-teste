<a href="{{ route('sales.index') }}" class="logo" style="background-color: #1d282c00;">
    <span class="logo-mini"><img src="{{ asset('app/dist/img/logo-sm.png') }}" alt="Logo" style="height:60px; vertical-align:middle;"></span>
    <span class="logo-lg"><img src="{{ asset('app/dist/img/logo.png') }}" alt="Logo" style="height:60px; vertical-align:middle;"></span>
</a>
<nav class="navbar navbar-static-top">
    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button"><span class="sr-only">Navegação</span></a>
    <div class="navbar-custom-menu"><ul class="nav navbar-nav"><li class="dropdown user user-menu"><a href="#" class="dropdown-toggle" data-toggle="dropdown"><img src="{{ Auth::user()->path_image ? asset(Auth::user()->path_image) : 'https://ui-avatars.com/api/?name=' . firstLetter(Auth::user()->name) . '&background=424242&color=0D8ABC&size=160' }}" class="user-image" alt="User Image"><span class="hidden-xs">{{ Auth::user()->name }}</span></a>
    <ul class="dropdown-menu"><li class="user-header"><img src="{{ Auth::user()->path_image ? asset(Auth::user()->path_image) : 'https://ui-avatars.com/api/?name=' . firstLetter(Auth::user()->name) . '&background=424242&color=0D8ABC&size=160' }}" class="img-circle" alt="User Image"><p>{{ Auth::user()->name }}<small>Membro desde {{ getYearFromDateTime(Auth::user()->created_at) }}</small></p></li>
    <li class="user-footer"><div class="pull-right"><form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn btn-default btn-flat">Sair</button></form></div></li></ul></li></ul></div>
</nav>
