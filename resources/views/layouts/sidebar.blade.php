          <!-- Left Sidebar  -->
            <div class="left-menu ">
                <div class="menubar-content">
                    <nav class="animated bounceInDown">
                        <ul class="nav nav-pills nav-sidebar nav-child-indent flex-column" id="sidebar">
                            <li class="lii {{ (request()->is('dashboard') || request()->is('dashboard/*') ) ? 'active' : '' }}">
                                <a href="{{ route('dashboard') }}"><i class="bi fs-5 pe-2 bi-graph-up-arrow"></i><span
                                        class="hide-menu ">{{ __('en.Dashboard') }}</span></a>
                            </li>
                            <li class="lii {{ (request()->is('customer') || request()->is('customer/*') ) ? 'active' : '' }}">
                                <a href="{{ route('customer.index') }}"><i class="bi fs-5 pe-2 bi-people-fill"></i><span
                                    class="hide-menu ">{{ __('en.Customers') }}</span></a>
                            </li>
                            <li class="lii {{ (request()->is('product') || request()->is('product/*') ) ? 'active' : '' }}">
                                <a href="{{ route('product.index') }}"><i class="bi fs-5 pe-2 bi-boxes"></i><span
                                    class="hide-menu ">{{ __('en.Products') }}</span></a>
                            </li>

                            <li class="lii {{ (request()->is('purchase') || request()->is('purchase/*') ) ? 'active' : '' }}">
                                <a href="{{ route('purchase.index') }}"><i class="bi fs-5 pe-2 bi-receipt-cutoff"></i><span
                                        class="hide-menu ">{{ __('en.Purchase') }}</span></a>
                            </li>

                            <li class="lii {{ (request()->is('production') || request()->is('production/*') ) ? 'active' : '' }}">
                                <a href="{{ route('production.index') }}"><i class="bi fs-5 pe-2 bi-repeat"></i><span
                                        class="hide-menu ">{{ __('en.Production') }}</span></a>
                            </li>

                            <li class="lii {{ (request()->is('sale') || request()->is('sale/*') ) ? 'active' : '' }}">
                                <a href="{{ route('sale.index') }}"><i class="bi fs-5 pe-2 bi-cart4"></i><span
                                        class="hide-menu ">{{ __('en.Sale') }}</span></a>
                            </li>


                            <li class="lii {{ (request()->is('expense') || request()->is('expense/*') ) ? 'active' : '' }}">
                                <a href="{{ route('expense.index') }}"><i class="bi fs-5 pe-2 bi-wallet2"></i><span
                                        class="hide-menu ">{{ __('en.Expense') }}</span></a>
                            </li>

                            <li class="lii {{ (request()->is('gate-pass') || request()->is('gate-pass/*') ) ? 'active' : '' }}">
                                <a href="{{ route('gate-pass.index') }}"><i class="bi fs-5 pe-2 bi-truck"></i><span
                                        class="hide-menu ">{{ __('en.Gate Pass') }}</span></a>
                            </li>

                            <li class="lii {{ (request()->is('profit-loss') || request()->is('profit-loss/*') ) ? 'active' : '' }}">
                                <a href="{{ route('profit-loss.index') }}"><i class="bi fs-5 pe-2 bi-graph-up-arrow"></i><span
                                        class="hide-menu ">{{ __('en.Profit & Loss') }}</span></a>
                            </li>

                        </ul>
                    </nav>
                </div>
            </div>
            <!-- End Left Sidebar  -->

            <div class="content-wrapper">
                <div class="min-height-css">
