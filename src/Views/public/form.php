<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SENATI Digital - Registro de Estudiantes</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <style>
        .wizard-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .progress-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }

        .progress-bar::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 4px;
            background: #e0e0e0;
            transform: translateY(-50%);
            z-index: 1;
        }

        .progress-step {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #666;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .progress-step.active {
            background: #1e3a5f;
            color: white;
            transform: scale(1.1);
        }

        .progress-step.completed {
            background: #28a745;
            color: white;
        }

        .progress-step-label {
            position: absolute;
            top: 60px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            white-space: nowrap;
            color: #666;
            font-weight: normal;
        }

        .progress-step.active .progress-step-label {
            color: #1e3a5f;
            font-weight: bold;
        }

        .step-content {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .step-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .step-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
        }

        .step-actions button {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-prev {
            background: #6c757d;
            color: white;
        }

        .btn-prev:hover {
            background: #5a6268;
        }

        .btn-next {
            background: #1e3a5f;
            color: white;
        }

        .btn-next:hover {
            background: #2c5282;
        }

        .btn-submit {
            background: #28a745;
            color: white;
        }

        .btn-submit:hover {
            background: #218838;
        }

        .step-error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 10px;
            display: none;
        }

        .input-error {
            border-color: #dc3545 !important;
        }
    </style>
</head>
<body class="public-page">
    <div class="public-container">
        <div class="public-header">
            <div class="logo">
                <h1>SENATI DIGITAL</h1>
                <p>Sistema de Registro de Estudiantes</p>
                <p style="margin-top: 12px; font-size: 17px; opacity: 0.95; font-weight: 300;">Tu futuro profesional comienza aquí</p>
            </div>
        </div>

        <div class="form-container wizard-container">
            <form method="POST" action="/" id="wizardForm">
                <?php echo csrf_field(); ?>

                <!-- Barra de Progreso -->
                <div class="progress-bar">
                    <div class="progress-step active" data-step="1">
                        1
                        <span class="progress-step-label">Datos Personales</span>
                    </div>
                    <div class="progress-step" data-step="2">
                        2
                        <span class="progress-step-label">Apoderado</span>
                    </div>
                    <div class="progress-step" data-step="3">
                        3
                        <span class="progress-step-label">Ubicación</span>
                    </div>
                    <div class="progress-step" data-step="4">
                        4
                        <span class="progress-step-label">Académico</span>
                    </div>
                    <div class="progress-step" data-step="5">
                        5
                        <span class="progress-step-label">Contacto</span>
                    </div>
                    <div class="progress-step" data-step="6">
                        6
                        <span class="progress-step-label">Interés</span>
                    </div>
                </div>

                <!-- Paso 1: Datos Personales -->
                <div class="step-content active" data-step="1">
                    <div class="form-section">
                        <h2>Paso 1: Datos Personales</h2>

                        <div class="form-group">
                            <label for="document_type">Tipo de Documento *</label>
                            <select id="document_type" name="document_type" required>
                                <option value="DNI">DNI</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="document_number">Número de Documento *</label>
                            <input type="text" id="document_number" name="document_number" required pattern="[0-9]{8}" maxlength="8" placeholder="Ingrese 8 dígitos">
                            <small>Ingrese 8 dígitos</small>
                            <small id="dni-status" style="color: #28a745; display: none;">✓ Datos cargados automáticamente</small>
                        </div>

                        <div class="form-group">
                            <label for="first_name">Nombres *</label>
                            <input type="text" id="first_name" name="first_name" required placeholder="Ej: Juan Carlos">
                        </div>

                        <div class="form-group">
                            <label for="last_name_paterno">Apellido Paterno *</label>
                            <input type="text" id="last_name_paterno" name="last_name_paterno" required placeholder="Ej: Pérez">
                        </div>

                        <div class="form-group">
                            <label for="last_name_materno">Apellido Materno</label>
                            <input type="text" id="last_name_materno" name="last_name_materno" placeholder="Ej: García">
                        </div>

                        <div class="form-group">
                            <label for="phone_number">Número de Celular *</label>
                            <input type="tel" id="phone_number" name="phone_number" required pattern="[0-9]{9}" maxlength="9" placeholder="912345678">
                            <small>Ejemplo: 912345678</small>
                        </div>

                        <div class="form-group">
                            <label for="email">Correo Electrónico *</label>
                            <input type="email" id="email" name="email" required placeholder="usuario@gmail.com" style="width: 100%;">
                            <small>Ejemplo: usuario@gmail.com, usuario@hotmail.com</small>
                        </div>
                    </div>
                </div>

                <!-- Paso 2: Datos de Apoderado -->
                <div class="step-content" data-step="2">
                    <div class="form-section">
                        <h2>Paso 2: Datos de Apoderado</h2>
                        <p style="color: #666; margin-bottom: 20px;">Esta sección es opcional. Completa los datos si eres menor de edad o si deseas proporcionar información de un apoderado.</p>

                        <div class="form-group">
                            <label for="guardian_full_name">Nombres Completos del Apoderado</label>
                            <input type="text" id="guardian_full_name" name="guardian_full_name" placeholder="Ej: María Elena Rodríguez">
                        </div>

                        <div class="form-group">
                            <label for="guardian_dni">DNI del Apoderado</label>
                            <input type="text" id="guardian_dni" name="guardian_dni" pattern="[0-9]{8}" maxlength="8" placeholder="Ingrese 8 dígitos">
                            <small>Ingrese 8 dígitos</small>
                        </div>

                        <div class="form-group">
                            <label for="guardian_phone">Celular del Apoderado</label>
                            <input type="tel" id="guardian_phone" name="guardian_phone" pattern="[0-9]{9}" maxlength="9" placeholder="912345678">
                            <small>Ejemplo: 912345678</small>
                        </div>

                        <div class="form-group">
                            <label for="guardian_email">Correo del Apoderado</label>
                            <input type="email" id="guardian_email" name="guardian_email" placeholder="apoderado@gmail.com">
                            <small>Ejemplo: apoderado@gmail.com</small>
                        </div>

                        <div class="form-group">
                            <label for="guardian_relationship">Parentesco</label>
                            <select id="guardian_relationship" name="guardian_relationship">
                                <option value="">Seleccione...</option>
                                <option value="Padre">Padre</option>
                                <option value="Madre">Madre</option>
                                <option value="Tío">Tío</option>
                                <option value="Tía">Tía</option>
                                <option value="Abuelo">Abuelo</option>
                                <option value="Abuela">Abuela</option>
                                <option value="Hermano">Hermano</option>
                                <option value="Hermana">Hermana</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Paso 3: Ubicación -->
                <div class="step-content" data-step="3">
                    <div class="form-section">
                        <h2>Paso 3: Ubicación</h2>

                        <div class="form-group">
                            <label for="department">Departamento *</label>
                            <select id="department" name="department" required>
                                <option value="">Seleccione...</option>
                                <option value="Amazonas">Amazonas</option>
                                <option value="Ancash">Ancash</option>
                                <option value="Apurímac">Apurímac</option>
                                <option value="Arequipa">Arequipa</option>
                                <option value="Ayacucho">Ayacucho</option>
                                <option value="Cajamarca">Cajamarca</option>
                                <option value="Callao">Callao</option>
                                <option value="Cusco">Cusco</option>
                                <option value="Huancavelica">Huancavelica</option>
                                <option value="Huánuco">Huánuco</option>
                                <option value="Ica">Ica</option>
                                <option value="Junín">Junín</option>
                                <option value="La Libertad">La Libertad</option>
                                <option value="Lambayeque">Lambayeque</option>
                                <option value="Lima">Lima</option>
                                <option value="Loreto">Loreto</option>
                                <option value="Madre de Dios">Madre de Dios</option>
                                <option value="Moquegua">Moquegua</option>
                                <option value="Pasco">Pasco</option>
                                <option value="Piura">Piura</option>
                                <option value="Puno">Puno</option>
                                <option value="San Martín">San Martín</option>
                                <option value="Tacna">Tacna</option>
                                <option value="Tumbes">Tumbes</option>
                                <option value="Ucayali">Ucayali</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="province">Provincia *</label>
                            <select id="province" name="province" required>
                                <option value="">Seleccione departamento primero</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="district">Distrito *</label>
                            <select id="district" name="district" required>
                                <option value="">Seleccione provincia primero</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Paso 4: Información Académica -->
                <div class="step-content" data-step="4">
                    <div class="form-section">
                        <h2>Paso 4: Información Académica</h2>

                        <div class="form-group">
                            <label for="school">Colegio *</label>
                            <input type="text" id="school" name="school" required placeholder="Ej: Colegio Nacional">
                        </div>

                        <div class="form-group">
                            <label for="grade_year">Año/Grado *</label>
                            <select id="grade_year" name="grade_year" required>
                                <option value="">Seleccione...</option>
                                <option value="4to">4to de Secundaria</option>
                                <option value="5to">5to de Secundaria</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Paso 5: Preferencias de Contacto -->
                <div class="step-content" data-step="5">
                    <div class="form-section">
                        <h2>Paso 5: Preferencias de Contacto</h2>

                        <div class="form-group">
                            <label>Medio de Contacto (Puede seleccionar hasta 2)</label>
                            <div class="checkbox-group">
                                <label>
                                    <input type="checkbox" name="contact_method[]" value="Llamada"> Llamada
                                </label>
                                <label>
                                    <input type="checkbox" name="contact_method[]" value="WhatsApp"> WhatsApp
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="preferred_schedule">Horario Preferido *</label>
                            <select id="preferred_schedule" name="preferred_schedule" required>
                                <option value="">Seleccione...</option>
                                <option value="La V de 08:00 a.m. a 2:00 p.m.">La V de 08:00 a.m. a 2:00 p.m.</option>
                                <option value="La V de 01:00 p.m. a 6:00 p.m.">La V de 01:00 p.m. a 6:00 p.m.</option>
                                <option value="La V de 06:00 p.m. a 8:00 p.m.">La V de 06:00 p.m. a 8:00 p.m.</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Paso 6: Interés -->
                <div class="step-content" data-step="6">
                    <div class="form-section">
                        <h2>Paso 6: Interés</h2>

                        <div class="form-group">
                            <label for="career_interest">Carrera de Interés *</label>
                            <select id="career_interest" name="career_interest" required>
                                <option value="">Seleccione...</option>
                                <option value="Mecánica Automotriz">Mecánica Automotriz</option>
                                <option value="Electricidad Industrial">Electricidad Industrial</option>
                                <option value="Informática y Computación">Informática y Computación</option>
                                <option value="Refrigeración y Climatización">Refrigeración y Climatización</option>
                                <option value="Electrónica Industrial">Electrónica Industrial</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Nivel de Interés en SENATI (1-5) *</label>
                            <div class="rating-group">
                                <label>
                                    <input type="radio" name="interest_level" value="1" required> 1 - Muy bajo
                                </label>
                                <label>
                                    <input type="radio" name="interest_level" value="2"> 2 - Bajo
                                </label>
                                <label>
                                    <input type="radio" name="interest_level" value="3"> 3 - Medio
                                </label>
                                <label>
                                    <input type="radio" name="interest_level" value="4"> 4 - Alto
                                </label>
                                <label>
                                    <input type="radio" name="interest_level" value="5"> 5 - Muy alto
                                </label>
                            </div>
                            <small>Este campo es obligatorio para poder guardar el formulario</small>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notas Adicionales</label>
                            <textarea id="notes" name="notes" rows="4" placeholder="Escribe cualquier información adicional que quieras compartir..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Botones de Navegación -->
                <div class="step-actions">
                    <button type="button" class="btn-prev" id="prevBtn" style="display: none;">Anterior</button>
                    <button type="button" class="btn-next" id="nextBtn">Siguiente</button>
                    <button type="submit" class="btn-submit" id="submitBtn" style="display: none;">Registrarse</button>
                </div>

                <div class="form-footer">
                    <p>Al enviar este formulario, autoriza a SENATI a contactarle para brindarle información sobre sus programas educativos.</p>
                    <p style="margin-top: 10px;">
                        <a href="/seguimiento" style="color: #003366; font-weight: 600;">¿Ya te registraste? Consulta el estado de tu solicitud →</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script src="/assets/js/peru_locations.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentStep = 1;
            const totalSteps = 6;

            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const submitBtn = document.getElementById('submitBtn');

            // Cascada de ubicaciones
            const departmentSelect = document.getElementById('department');
            const provinceSelect = document.getElementById('province');
            const districtSelect = document.getElementById('district');

            departmentSelect.addEventListener('change', function() {
                const department = this.value;
                provinceSelect.innerHTML = '<option value="">Seleccione...</option>';
                districtSelect.innerHTML = '<option value="">Seleccione provincia primero</option>';
                districtSelect.disabled = true;

                if (department && peruLocations[department]) {
                    Object.keys(peruLocations[department]).forEach(province => {
                        const option = document.createElement('option');
                        option.value = province;
                        option.textContent = province;
                        provinceSelect.appendChild(option);
                    });
                    provinceSelect.disabled = false;
                } else {
                    provinceSelect.disabled = true;
                }
            });

            provinceSelect.addEventListener('change', function() {
                const department = departmentSelect.value;
                const province = this.value;
                districtSelect.innerHTML = '<option value="">Seleccione...</option>';

                if (department && province && peruLocations[department] && peruLocations[department][province]) {
                    peruLocations[department][province].forEach(district => {
                        const option = document.createElement('option');
                        option.value = district;
                        option.textContent = district;
                        districtSelect.appendChild(option);
                    });
                    districtSelect.disabled = false;
                } else {
                    districtSelect.disabled = true;
                }
            });

            // Autocompletado DNI
            const dniInput = document.getElementById('document_number');
            const dniStatus = document.getElementById('dni-status');
            let debounceTimer;

            dniInput.addEventListener('input', function() {
                const dni = this.value.trim();

                if (dni.length === 8) {
                    clearTimeout(debounceTimer);
                    dniStatus.style.display = 'block';
                    dniStatus.textContent = '⏳ Consultando DNI...';
                    dniStatus.style.color = '#667eea';

                    debounceTimer = setTimeout(() => {
                        fetch(`/api/dni/${dni}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    if (data.data.first_name) document.getElementById('first_name').value = data.data.first_name;
                                    if (data.data.last_name_paterno) document.getElementById('last_name_paterno').value = data.data.last_name_paterno;
                                    if (data.data.last_name_materno) document.getElementById('last_name_materno').value = data.data.last_name_materno;
                                    if (data.data.phone_number) document.getElementById('phone_number').value = data.data.phone_number;
                                    if (data.data.email) document.getElementById('email').value = data.data.email;
                                    if (data.data.department) {
                                        document.getElementById('department').value = data.data.department;
                                        // Disparar evento change para cargar provincias
                                        document.getElementById('department').dispatchEvent(new Event('change'));
                                    }
                                    if (data.data.province) {
                                        // Esperar a que se carguen las provincias y luego seleccionar
                                        setTimeout(() => {
                                            const provinceSelect = document.getElementById('province');
                                            if (provinceSelect.querySelector(`option[value="${data.data.province}"]`)) {
                                                provinceSelect.value = data.data.province;
                                                provinceSelect.dispatchEvent(new Event('change'));
                                            }
                                        }, 100);
                                    }
                                    if (data.data.district) {
                                        // Esperar a que se carguen los distritos y luego seleccionar
                                        setTimeout(() => {
                                            const districtSelect = document.getElementById('district');
                                            if (districtSelect.querySelector(`option[value="${data.data.district}"]`)) {
                                                districtSelect.value = data.data.district;
                                            }
                                        }, 200);
                                    }
                                    if (data.data.school) document.getElementById('school').value = data.data.school;
                                    if (data.data.grade_year) document.getElementById('grade_year').value = data.data.grade_year;

                                    dniStatus.textContent = '✓ Datos cargados automáticamente';
                                    dniStatus.style.color = '#28a745';
                                } else {
                                    dniStatus.textContent = '✗ DNI no encontrado';
                                    dniStatus.style.color = '#dc3545';
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                dniStatus.textContent = '✗ Error al consultar DNI';
                                dniStatus.style.color = '#dc3545';
                            });
                    }, 500);
                } else {
                    dniStatus.style.display = 'none';
                }
            });

            // Validar paso actual
            function validateStep(step) {
                const stepContent = document.querySelector(`.step-content[data-step="${step}"]`);
                const requiredFields = stepContent.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(field => {
                    field.classList.remove('input-error');

                    if (field.type === 'radio') {
                        const radioGroup = stepContent.querySelectorAll(`input[name="${field.name}"]`);
                        const isChecked = Array.from(radioGroup).some(radio => radio.checked);
                        if (!isChecked) {
                            isValid = false;
                        }
                    } else if (field.value.trim() === '') {
                        field.classList.add('input-error');
                        isValid = false;
                    }
                });

                return isValid;
            }

            // Actualizar vista del paso
            function updateStep() {
                // Actualizar barra de progreso
                document.querySelectorAll('.progress-step').forEach(step => {
                    const stepNum = parseInt(step.dataset.step);
                    step.classList.remove('active', 'completed');

                    if (stepNum === currentStep) {
                        step.classList.add('active');
                    } else if (stepNum < currentStep) {
                        step.classList.add('completed');
                    }
                });

                // Mostrar contenido del paso actual
                document.querySelectorAll('.step-content').forEach(content => {
                    content.classList.remove('active');
                });
                document.querySelector(`.step-content[data-step="${currentStep}"]`).classList.add('active');

                // Actualizar botones
                prevBtn.style.display = currentStep === 1 ? 'none' : 'block';
                nextBtn.style.display = currentStep === totalSteps ? 'none' : 'block';
                submitBtn.style.display = currentStep === totalSteps ? 'block' : 'none';
            }

            // Siguiente paso
            nextBtn.addEventListener('click', function() {
                if (validateStep(currentStep)) {
                    if (currentStep < totalSteps) {
                        currentStep++;
                        updateStep();
                    }
                } else {
                    alert('Por favor completa todos los campos obligatorios');
                }
            });

            // Paso anterior
            prevBtn.addEventListener('click', function() {
                if (currentStep > 1) {
                    currentStep--;
                    updateStep();
                }
            });

            // Click en pasos de la barra de progreso
            document.querySelectorAll('.progress-step').forEach(step => {
                step.addEventListener('click', function() {
                    const targetStep = parseInt(this.dataset.step);
                    if (targetStep < currentStep) {
                        currentStep = targetStep;
                        updateStep();
                    }
                });
            });

            // Inicializar
            updateStep();
        });
    </script>
</body>
</html>
