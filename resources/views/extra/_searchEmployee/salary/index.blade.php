<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('employeeSearch');
        const list = document.getElementById('employeeList');
        const hiddenId = document.getElementById('employeeId');

        // === BUSCA DE FUNCIONÁRIO (igual antes) ===
        searchInput.addEventListener('input', async () => {
            const query = searchInput.value.trim();
            list.innerHTML = '';
            list.style.display = 'none';
            if (query.length < 2) return;

            try {
                const res = await fetch(
                    `{{ route('admin.salaryPayments.searchEmployeeAjax') }}?q=${encodeURIComponent(query)}`
                );
                const employees = await res.json();

                if (employees.length === 0) {
                    list.innerHTML =
                        '<div class="list-group-item text-muted">Nenhum funcionário encontrado</div>';
                    list.style.display = 'block';
                    return;
                }

                employees.forEach(employee => {
                    const item = document.createElement('a');
                    item.href = '#';
                    item.className = 'list-group-item list-group-item-action';
                    item.innerHTML =
                        `<strong>${employee.text}</strong><br><small class="text-muted">${employee.department}</small>`;
                    item.onclick = e => {
                        e.preventDefault();
                        selectEmployee(employee);
                        $('#employeeId').val(employee.id); // Atualiza o campo hidden
                        $('#departmentId').val(employee.departmentId); // Atualiza o campo hidden do departamento
                    };
                    list.appendChild(item);
                });
                list.style.display = 'block';
            } catch (err) {
                console.error(err);
            }
        });

        function selectEmployee(employee) {
            hiddenId.value = employee.id;
            document.getElementById('empName').textContent = employee.text;
            document.getElementById('empDept').textContent = employee.department;
            document.getElementById('empEmail').textContent = employee.email || '-';
            document.getElementById('empIban').textContent = employee.iban || '-';
            document.getElementById('employeeInfo').classList.remove('d-none');
            searchInput.value = employee.text;
            list.style.display = 'none';
            updateDiscount();
        }

        document.addEventListener('click', e => {
            if (!searchInput.contains(e.target) && !list.contains(e.target)) {
                list.style.display = 'none';
            }
        });

        // === MÁSCARA DE MOEDA ===
        $('.currency').mask('#.##0,00', {
            reverse: true
        });

        function formatMoney(value) {
            return Number(value).toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function updateDiscount() {
            if (!hiddenId.value) return;

            const base = parseFloat($('#baseSalary').val().replace(/\./g, '').replace(',', '.')) || 0;
            const subs = parseFloat($('#subsidies').val().replace(/\./g, '').replace(',', '.')) || 0;
            const month = $('#workMonth').val();

            fetch(
                    `{{ route('admin.salaryPayments.calculateDiscount') }}?employeeId=${hiddenId.value}&baseSalary=${base}&subsidies=${subs}&workMonth=${month}`
                )
                .then(r => r.json())
                .then(j => {
                    $('#discount').val(formatMoney(j.discount));
                    $('#absentInfo').text(
                        `Faltas injustificadas em ${month.replace('-', '/')} : ${j.absentDays} dia(s)`);
                });
        }

        $('#baseSalary, #subsidies, #workMonth').on('keyup change', updateDiscount);

        // AQUI ESTÁ A MÁGICA — ANTES DE ENVIAR, LIMPA TUDO!
        document.getElementById('salaryForm').addEventListener('submit', function(e) {
            // Remove máscara e converte para número limpo (ex: 12.345,67 → 12345.67)
            $('.currency').each(function() {
                let val = this.value;
                val = val.replace(/\./g, ''); // remove pontos
                val = val.replace(/,/g, '.'); // vírgula vira ponto
                this.value = parseFloat(val) || 0; // deixa só o número
            });
        });
    });
</script>
