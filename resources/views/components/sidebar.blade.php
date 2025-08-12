<div class="sidebar">
    <div class="scrollbar-inner sidebar-wrapper">
        <ul class="nav">
            @if(auth()->user()->role->name === 'admin' || auth()->user()->role->name === 'agent') 
                <li class="nav-item">
                <a href="{{ route('dashboard') }}" role="button" aria-expanded="false" aria-controls="dashboardMenu">
                        <i class="la la-dashboard"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
            @elseif(auth()->user()->role->name === 'employe')
                <li class="nav-item">
                    <a href="{{ route('employe.courriers.index') }}">
                        <i class="la la-inbox"></i>
                        <p>Courriers</p>
                    </a>
                </li>
            @endif
            <!-- Section des utilisateurs -->
            @if(auth()->user()->hasPermission('view_users')) 
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#userMenu" role="button" aria-expanded="false" aria-controls="userMenu">
                        <i class="la la-cogs"></i>
                        <p>Users</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="userMenu">
                        <ul class="nav flex-column ms-3">
                            @if(auth()->user()->hasPermission('create_user')) 
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('users.create') }}">Add Users</a>
                                </li>
                            @endif
                            @if(auth()->user()->hasPermission('list_users'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('users.index') }}">List Users</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>
            @endif

            <!-- Section des courriers -->
            @if(auth()->user()->hasPermission('view_courriers'))
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#courrierMenu" role="button" aria-expanded="false" aria-controls="courrierMenu">
                        <i class="la la-envelope"></i>
                        <p>Ajouter un courrier</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="courrierMenu">
                        <ul class="nav flex-column ms-3">
                            @if(auth()->user()->hasPermission('create_courrier'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('courriers.create') }}">Ajouter un courrier</a>
                                </li>
                            @endif
                            @if(auth()->user()->hasPermission('list_courriers'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('courriers.index') }}">Liste des courriers</a>
                                </li>
                            @endif
                            @if(auth()->user()->hasPermission('archive_courriers'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('courriers.archives') }}">Courriers archivés</a>
                                </li>
                            @endif
                            @if(auth()->user()->hasPermission('reports_courriers'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('courriers.reports') }}">Reports</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>
            @endif

            <!-- Section des employés -->
            @if(auth()->user()->hasPermission('view_employes')) 
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#employeMenu" role="button" aria-expanded="false" aria-controls="employeMenu">
                        <i class="la la-user"></i>
                        <p>Gestion des Employés</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="employeMenu">
                        <ul class="nav flex-column ms-3">
                            @if(auth()->user()->hasPermission('manage_presence')) 
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('gestion-presences.gp') }}">Suivi de présence</a>
                                </li>
                            @endif
                            @if(auth()->user()->hasPermission('view_conges'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('conges.conges') }}">Liste des congés</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>
            @endif
        </ul>
    </div>
</div>
