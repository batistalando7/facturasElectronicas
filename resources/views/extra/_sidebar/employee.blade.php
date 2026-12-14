 <!-- Meu perfil -->
 <li class="nxl-item nxl-caption">
     <label>Meu Perfil</label>
 </li>
 <li class="nxl-item">
     <a class="nxl-link" href="{{ route('profile.index') }}">
         <span class="nxl-micon"><i class="fas fa-user"></i></span>
         <span class="nxl-mtext">Meu Perfil</span>
     </a>
 </li>
 <!-- Meus Recursos -->
 <li class="nxl-item nxl-caption">
     <label>Meus Recursos</label>
 </li>
 <li class="nxl-item">
     <a class="nxl-link" href="{{ route('employee.vacations.index') }}">
         <span class="nxl-micon"><i class="fas fa-umbrella-beach"></i></span>
         <span class="nxl-mtext">Pedido de Férias</span>
     </a>
 </li>
 <li class="nxl-item">
     <a class="nxl-link" href="{{ route('admin.retirements.index') }}">
         <span class="nxl-micon"><i class="fas fa-user-check"></i></span>
         <span class="nxl-mtext">Reforma</span>
     </a>
 </li>
 <li class="nxl-item">
     <a class="nxl-link" href="{{ route('employee.leaves.index') }}">
         <span class="nxl-micon"><i class="fas fa-file-alt"></i></span>
         <span class="nxl-mtext">Pedidos de Licença</span>
     </a>
 </li>
 <li class="nxl-item">
     <a class="nxl-link" href="{{ route('employee.mobilities.index') }}">
         <span class="nxl-micon"><i class="fas fa-exchange-alt"></i></span>
         <span class="nxl-mtext">Pedidos de Mobilidade</span>
     </a>
</li>