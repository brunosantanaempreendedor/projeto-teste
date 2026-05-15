<section class="sidebar">
    <ul class="sidebar-menu" data-widget="tree">
        <li class="header" style="color: white;">Vendas</li>
        <li class="{{ request()->routeIs('sales.*') ? 'active' : '' }}"><a href="{{ route('sales.index') }}"><i class="fa fa-shopping-cart"></i> <span>Vendas</span></a></li>
        <li class="{{ request()->routeIs('clients.*') ? 'active' : '' }}"><a href="{{ route('clients.index') }}"><i class="fa fa-users"></i> <span>Clientes</span></a></li>
        <li class="{{ request()->routeIs('products.*') ? 'active' : '' }}"><a href="{{ route('products.index') }}"><i class="fa fa-cubes"></i> <span>Produtos</span></a></li>
        <li class="{{ request()->routeIs('payment-methods.*') ? 'active' : '' }}"><a href="{{ route('payment-methods.index') }}"><i class="fa fa-credit-card"></i> <span>Formas de Pagamento</span></a></li>
    </ul>
</section>
