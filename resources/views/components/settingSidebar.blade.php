 <!-- [ Content Sidebar ] start -->
 <div class="content-sidebar content-sidebar-md" data-scrollbar-target="#psScrollbarInit">
     <div class="content-sidebar-header bg-white sticky-top hstack justify-content-between">
         <h4 class="fw-bolder mb-0">Configurações</h4>
         <a href="javascript:void(0);" class="app-sidebar-close-trigger d-flex">
             <i class="feather-x"></i>
         </a>
     </div>
     <div class="content-sidebar-body">
         <ul class="nav flex-column nxl-content-sidebar-item">
             <li class="nav-item">
                 <a class="nav-link {{ Request()->routeIs('admin.settings.*') ? 'active' : '' }}"
                     href="{{ route('admin.settings.index') }}">
                     <i class="fas fa-gear"></i>
                     <span>Gerais</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a class="nav-link {{ Request()->routeIs('admin.departments.*') ? 'active' : '' }}"
                     href="{{ route('admin.departments.index') }}">
                     <i class="fas fa-columns"></i>
                     <span>Departamentos</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a class="nav-link {{ Request()->routeIs('admin.positions.*') ? 'active' : '' }}"
                     href="{{ route('admin.positions.index') }}">
                     <i class="fas fa-briefcase"></i>
                     <span>Cargos</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a class="nav-link {{ Request()->routeIs('admin.roles.*') ? 'active' : '' }}"
                     href="{{ route('admin.roles.index') }}">
                     <i class="fas fa-check-circle"></i>
                     <span>Função</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a class="nav-link {{ Request()->routeIs('admin.specialties.*') ? 'active' : '' }}"
                     href="{{ route('admin.specialties.index') }}">
                     <i class="fas fa-star"></i>
                     <span>Especialidade</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a class="nav-link {{ Request()->routeIs('admin.employeeTypes.*') ? 'active' : '' }}"
                     href="{{ route('admin.employeeTypes.index') }}">
                     <i class="fas fa-id-badge"></i>
                     <span>Vínculo</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a class="nav-link {{ Request()->routeIs('admin.employeeCategories.*') ? 'active' : '' }}"
                     href="{{ route('admin.employeeCategories.index') }}">
                     <i class="fas fa-tag"></i>
                     <span>Categoria</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a class="nav-link {{ Request()->routeIs('admin.courses.*') ? 'active' : '' }}"
                     href="{{ route('admin.courses.index') }}">
                     <i class="fas fa-book-open"></i>
                     <span>Curso</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a class="nav-link {{ Request()->routeIs('admin.leaveTypes.*') ? 'active' : '' }}"
                     href="{{ route('admin.leaveTypes.index') }}">
                     <i class="fas fa-file-contract"></i>
                     <span>Tipos de licença</span>
                 </a>
             </li>
             <li class="nav-item">
                 <a class="nav-link {{ Request()->routeIs('admin.heritageTypes.*') ? 'active' : '' }}"
                     href="{{ route('admin.heritageTypes.index') }}">
                     <i class="fas fa-building"></i>
                     <span>Categorias de Património</span>
                 </a>
             </li>
         </ul>
     </div>
 </div>
 <!-- [ Content Sidebar  ] end -->
