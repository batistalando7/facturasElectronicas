@push('scripts')
<script>
$(document).ready(function() {
    const $search = $('#employeeSearch');
    const $list   = $('#employeeList');
    const $info   = $('#employeeInfo');

    let searchTimer;
    let currentRequest;

    // Helpers — tolerantes a string OU objeto
    function deptTitle(emp) {
        if (!emp.department) return 'Sem departamento';
        return typeof emp.department === 'string'
            ? emp.department
            : (emp.department.title || 'Sem departamento');
    }
    function deptId(emp) {
        if (emp.departmentId) return emp.departmentId;
        if (emp.department && typeof emp.department === 'object') return emp.department.id || '';
        return '';
    }

    function resetSelection() {
        $('#employeeId').val('');
        $('#departmentId').val('');
        $info.addClass('d-none');
    }

    $search.on('input', function() {
        const query = $(this).val().trim();

        resetSelection();
        clearTimeout(searchTimer);
        if (currentRequest) { currentRequest.abort(); currentRequest = null; }

        if (query.length < 2) {
            $list.hide().empty();
            return;
        }

        searchTimer = setTimeout(function() {
            currentRequest = $.ajax({
                url: "{{ route('admin.employees.searchEmployee') }}",  // ← ajusta à tua rota
                method: 'GET',
                dataType: 'json',
                data: { q: query },   // ← ajusta: 'q' ou 'search' conforme o controller
                success: function(response) {
                    // Aceita { employees: [...] } ou array direto
                    const employees = Array.isArray(response)
                        ? response
                        : (Array.isArray(response.employees) ? response.employees : []);

                    if (!employees.length) {
                        $list.html('<div class="list-group-item text-muted">Nenhum funcionário encontrado</div>')
                             .show();
                        return;
                    }

                    $list.empty();
                    employees.forEach(function(emp) {
                        // Compatível com { text } (searchEmployeeAjax) ou { name } (searchEmployee)
                        const displayName = emp.text || emp.name || 'Sem nome';
                        const title = deptTitle(emp);

                        $('<a href="#" class="list-group-item list-group-item-action">')
                            .append($('<strong>').text(displayName))
                            .append($('<br>'))
                            .append($('<small class="text-muted">').text(title))
                            .on('click', function(e) {
                                e.preventDefault();
                                selectEmployee(emp);
                            })
                            .appendTo($list);
                    });
                    $list.show();
                },
                error: function(xhr, status) {
                    if (status === 'abort') return;
                    $list.html('<div class="list-group-item text-danger">Erro ao buscar funcionários</div>')
                         .show();
                },
                complete: function() { currentRequest = null; }
            });
        }, 300);
    });

    function selectEmployee(emp) {
        // Preenche os hidden do form
        $('#employeeId').val(emp.id || '');
        $('#departmentId').val(deptId(emp));

        // Preenche o cartão de info
        $('#empName').text(emp.text || emp.name || '-');
        $('#empDept').text(deptTitle(emp));
        $('#empEmail').text(emp.email || '-');
        $('#empIban').text(emp.iban || '-');

        // Mostra o cartão + preenche o input
        $info.removeClass('d-none');
        $search.val(emp.text || emp.name || '');
        $list.hide().empty();
    }

    // Fecha o dropdown ao clicar fora
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#employeeSearch, #employeeList').length) {
            $list.hide();
        }
    });

    // Validação no submit
    $('#leaveRequestForm').on('submit', function(e) {   // ← dá um id ao form
        if (!$('#employeeId').val()) {
            e.preventDefault();
            alert('Selecione um funcionário da lista.');
        }
    });
});
</script>
@endpush