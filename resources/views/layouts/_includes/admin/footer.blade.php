<!-- [ Footer ] start -->
<footer class="footer ">
    <p class="fs-11 text-muted fw-medium text-uppercase mb-0 copyright">
        <span>TODOS OS DIREITOS RESERVADOS © Gestão de Capital Humano INFOSI </span>
        <script>
            document.write(new Date().getFullYear());
        </script>
    </p>
    <div class="d-flex align-items-center gap-4">
        <a href="javascript:void(0);" class="fs-11 fw-semibold text-uppercase">Termos & Condições</a>
        <a href="javascript:void(0);" class="fs-11 fw-semibold text-uppercase">Política de Privacidade</a>
    </div>
</footer>
<!-- [ Footer ] end -->

<!-- Scripts do alerts -->
{{-- <script src="{{ asset('assets/vendors/js/sweetalert2.all.min.js') }}"></script> --}}
<script src="{{ asset('assets/js/alerts.js') }}"></script>
<!-- Vendors JS -->
<script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/apexcharts.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/moment.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/circle-progress.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/dataTables.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/dataTables.bs5.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/select2.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/select2-active.min.js') }}"></script>

<!-- Common JS -->
<script src="{{ asset('assets/js/common-init.min.js') }}"></script>
<script src="{{ asset('assets/js/leads-init.min.js') }}"></script>
<script src="{{ asset('assets/js/dashboard-init.min.js') }}"></script>
<script src="{{ asset('assets/js/widgets-charts-init.min.js') }}"></script>

<!-- Theme Customizer -->
<script src="{{ asset('assets/js/theme-customizer-init.min.js') }}"></script>
<script src="https://unpkg.com/feather-icons"></script>

<!-- Script para Centralizar os menus ativos no sidebar -->
<script src="{{ asset('assets/js/my-scrypt.js') }}"></script>

<script>
    //select2
    $('.select2').select2();
</script>

@stack('scripts')

</body>

</html>
