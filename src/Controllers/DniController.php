<?php

namespace App\Controllers;

class DniController
{
    public function consult($dni)
    {
        // Validar formato de DNI (8 dígitos)
        if (!preg_match('/^[0-9]{8}$/', $dni)) {
            json(['error' => 'Formato de DNI inválido'], 400);
        }

        // Primero buscar en base de datos local
        $student = db()->fetchOne(
            "SELECT * FROM students WHERE document_number = ?",
            [$dni]
        );

        if ($student) {
            json([
                'success' => true,
                'data' => [
                    'first_name' => $student['first_name'],
                    'last_name_paterno' => $student['last_name_paterno'],
                    'last_name_materno' => $student['last_name_materno'],
                    'phone_number' => $student['phone_number'],
                    'email' => $student['email'],
                    'department' => $student['department'],
                    'province' => $student['province'],
                    'district' => $student['district'],
                    'school' => $student['school'],
                    'grade_year' => $student['grade_year'],
                    'source' => 'local_db'
                ]
            ]);
        }

        // Si no está en BD local, consultar API externa (simulado)
        // En producción, aquí se conectaría a la API de RENIEC o servicio similar
        $apiData = $this->consultExternalApi($dni);

        if ($apiData) {
            json([
                'success' => true,
                'data' => array_merge($apiData, ['source' => 'external_api'])
            ]);
        }

        json(['error' => 'DNI no encontrado'], 404);
    }

    private function consultExternalApi($dni)
    {
        $apiUrl = getenv('DNI_API_URL');
        $apiToken = getenv('DNI_API_TOKEN');

        // Si no hay configuración de API, usar datos simulados
        if (!$apiUrl || !$apiToken || $apiToken === 'your_jsonpe_token_here') {
            return $this->getSimulatedData($dni);
        }

        try {
            // Usar cURL para hacer la petición a la API de Json.pe
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $apiToken,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['dni' => $dni]));
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                $data = json_decode($response, true);

                if (isset($data['success']) && $data['success'] && isset($data['data'])) {
                    $person = $data['data'];

                    // Mapear campos de la API de Json.pe a nuestro formato
                    return [
                        'first_name' => $person['nombres'] ?? '',
                        'last_name_paterno' => $person['apellidoPaterno'] ?? '',
                        'last_name_materno' => $person['apellidoMaterno'] ?? '',
                        'phone_number' => '',
                        'email' => '',
                        'department' => $person['departamento'] ?? '',
                        'province' => $person['provincia'] ?? '',
                        'district' => $person['distrito'] ?? '',
                        'school' => '',
                        'grade_year' => ''
                    ];
                }
            }

            return null;
        } catch (Exception $e) {
            logger('Error al consultar API DNI: ' . $e->getMessage(), 'error');
            return null;
        }
    }

    private function getSimulatedData($dni)
    {
        // Datos simulados para pruebas cuando no hay API configurada
        $simulatedData = [
            '12345678' => [
                'first_name' => 'Juan',
                'last_name_paterno' => 'Pérez',
                'last_name_materno' => 'García',
                'phone_number' => '',
                'email' => '',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'San Miguel',
                'school' => '',
                'grade_year' => ''
            ],
            '87654321' => [
                'first_name' => 'María',
                'last_name_paterno' => 'Rodríguez',
                'last_name_materno' => 'López',
                'phone_number' => '',
                'email' => '',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'Miraflores',
                'school' => '',
                'grade_year' => ''
            ]
        ];

        return $simulatedData[$dni] ?? null;
    }
}
