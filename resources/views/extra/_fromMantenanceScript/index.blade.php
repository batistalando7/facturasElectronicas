    <script>
        const oldServices = @json($maintenance->services ?? []);

        document.addEventListener('DOMContentLoaded', function() {
            const selectedVehicle = document.querySelector('#vehicleId option[selected]');
            const selectedType = document.querySelector('#type option[selected]');

            if (selectedVehicle) {
                loadVehicleDetails(selectedVehicle.value);
            }
            if (selectedType) {
                toggleSubtypes(selectedType.value);
            }

            if (oldServices) {
                console.log(oldServices)
                //carregar serviços antigos
                loadOldServices();
            }
        });

        function loadOldServices() {
            if (!oldServices) return;

            Object.keys(oldServices).forEach(service => {
                const checkbox = document.querySelector(`input[name="services[${service}]"]`);

                if (checkbox) {
                    checkbox.checked = true;

                    // dispara criação dos campos
                    toggleServiceDetails(service, true);

                    // preencher valores (espera o DOM criar)
                    setTimeout(() => {
                        const detail = document.getElementById(`detail-${service}`);
                        if (!detail) return;

                        const inputs = detail.querySelectorAll('input');

                        if (typeof oldServices[service] === 'object') {
                            Object.values(oldServices[service]).forEach((value, index) => {
                                if (inputs[index]) {
                                    inputs[index].value = value;
                                }
                            });
                        }
                    }, 100);
                }

                // caso seja "outros"
                if (service === 'outros') {
                    const outrosCheckbox = document.querySelector(`input[name="services[outros]"]`);
                    if (outrosCheckbox) {
                        outrosCheckbox.checked = true;
                        toggleOtherServices(true);

                        const textarea = document.querySelector(`textarea[name="services[outros_details]"]`);
                        if (textarea) {
                            textarea.value = oldServices['outros_details'] ?? '';
                        }
                    }
                }
            });
        }

        function loadVehicleDetails(id) {
            const opt = document.querySelector(`#vehicleId option[value="${id}"]`);
            if (opt) {
                document.getElementById('brand').textContent = opt.dataset.brand;
                document.getElementById('model').textContent = opt.dataset.model;
                document.getElementById('year').textContent = opt.dataset.year;
                document.getElementById('plate').textContent = opt.dataset.plate;
                document.getElementById('vehicleDetails').style.display = 'flex';
            }
        }

        function toggleSubtypes(type) {
            document.getElementById('subtypesSection').style.display = 'block';
            ['preventive', 'corrective', 'repair'].forEach(id => document.getElementById(id).style.display = 'none');
            if (type) document.getElementById(type.toLowerCase()).style.display = 'block';
        }

        function toggleServiceDetails(service, checked) {
            const container = document.getElementById('serviceDetails');
            const existing = document.getElementById(`detail-${service}`);
            if (checked && !existing) {
                let html = '';
                if (service === 'troca_oleo') {
                    html = `<div class="service-detail-row row g-3 mt-2" id="detail-${service}">
                <div class="col-md-5"><input type="text" name="services[${service}][tipo]" placeholder="Tipo de Óleo" class="form-control"></div>
                <div class="col-md-5"><input type="text" name="services[${service}][quantidade]" placeholder="Quantidade" class="form-control"></div>
                <div class="col-md-2"><button type="button" class="btn btn-sm btn-danger" onclick="removeDetail('${service}')">×</button></div>
            </div>`;
                } else {
                    html = `<div class="service-detail-row row g-3 mt-2" id="detail-${service}">
                <div class="col-md-10"><input type="text" name="services[${service}][tipo]" placeholder="Tipo" class="form-control"></div>
                <div class="col-md-2"><button type="button" class="btn btn-sm btn-danger" onclick="removeDetail('${service}')">×</button></div>
            </div>`;
                }
                container.insertAdjacentHTML('beforeend', html);
            } else if (!checked && existing) {
                existing.remove();
            }
        }

        function removeDetail(service) {
            const el = document.getElementById(`detail-${service}`);
            if (el) el.remove();
            const checkbox = document.querySelector(`input[name="services[${service}]"]`);
            if (checkbox) checkbox.checked = false;
        }

        function toggleOtherServices(checked) {
            document.getElementById('otherServices').style.display = checked ? 'block' : 'none';
        }

    </script>
