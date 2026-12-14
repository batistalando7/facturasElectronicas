<script>
    
    document.addEventListener('DOMContentLoaded', () => {
        const employeeSearch = document.getElementById('employeeSearch'),
            employeeList = document.getElementById('employeeList'),
            selectedTable = document.querySelector('#selectedTable tbody');
        let selectedEmployees = {};

        const searchUrl = "{{ route('admin.extras.searchEmployee') }}";

        employeeSearch.addEventListener('input', async () => {
            const query = employeeSearch.value.trim();
            employeeList.innerHTML = '';
            if (!query) return;
            try {
                const response = await fetch(`${searchUrl}?q=${encodeURIComponent(query)}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!response.ok) return;
                const data = await response.json();
                data.forEach(employee => {
                    if (selectedEmployees[employee.id]) return;
                    const item = document.createElement('a');
                    item.href = '#';
                    item.className = 'list-group-item list-group-item-action';
                    item.innerHTML =
                        `<strong>${employee.text}</strong><br><small>${employee.extra}</small>`;
                    item.onclick = event => {
                        event.preventDefault();
                        document.getElementById('employeeTable').style.display = 'block';
                        addParticipant(employee);
                    };
                    employeeList.appendChild(item);
                });
            } catch (error) {
                console.error('Falha ao buscar funcionários:', error);
            }
        });

        function addParticipant(employee) {
            selectedEmployees[employee.id] = true;
            const tableRow = document.createElement('tr');
            tableRow.dataset.id = employee.id;
            tableRow.innerHTML = `
                                                        <td>
                                                            ${employee.text}
                                                            <input type="hidden" name="participants[]" value="${employee.id}">
                                                        </td>
                                                        <td>${employee.extra}</td>
                                                        <td><button type="button" class="btn btn-sm btn-danger remove-participant">Remover</button></td>
                                                    `;
            tableRow.querySelector('.remove-participant').onclick = () => {
                delete selectedEmployees[employee.id];
                tableRow.remove();
                if (Object.keys(selectedEmployees).length === 0) {
                    document.getElementById('employeeTable').style.display = 'none';
                }
            };
            selectedTable.appendChild(tableRow);
            employeeList.innerHTML = '';
            employeeSearch.value = '';
        }
    });
</script>
