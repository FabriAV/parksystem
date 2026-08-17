<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PeriodoModel;

class PeriodoController extends BaseController
{
    protected $periodoModel;

    public function __construct()
    {
        $this->periodoModel = new PeriodoModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Períodos'
        ]);

        return view('horarios/index', $data);
    }

    public function crear()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Invalid request']);
        }

        $rules = [
            'periodo' => 'required|regex_match[/^\d{4}-(0[1-9]|1[0-2])$/]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $this->validator->getErrors()
            ]);
        }

        [$anio, $mes] = explode('-', $this->request->getPost('periodo'));
        $anio = (int) $anio;
        $mes = (int) $mes;

        if (!$this->esPeriodoActualOFuturo($mes, $anio)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No se puede crear un período pasado'
            ]);
        }

        if ($this->periodoModel->periodoExiste($mes, $anio)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Este período ya está registrado'
            ]);
        }

        if ($this->periodoModel->insert([
            'mes' => $mes,
            'año' => $anio
        ])) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Período creado correctamente'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'No se pudo crear el período',
            'errors' => $this->periodoModel->errors()
        ]);
    }

    public function editar($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Invalid request']);
        }

        $periodoActual = $this->periodoModel->find($id);

        if (!$periodoActual) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Período no encontrado'
            ]);
        }

        if (!$this->esPeriodoActualOFuturo(
            (int) $periodoActual['mes'],
            (int) $periodoActual['año']
        )) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No se puede editar un período pasado'
            ]);
        }

        $rules = [
            'periodo' => 'required|regex_match[/^\d{4}-(0[1-9]|1[0-2])$/]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $this->validator->getErrors()
            ]);
        }

        [$anio, $mes] = explode('-', $this->request->getPost('periodo'));
        $anio = (int) $anio;
        $mes = (int) $mes;

        if (!$this->esPeriodoActualOFuturo($mes, $anio)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No se puede asignar un período pasado'
            ]);
        }

        if ($this->periodoModel->periodoExiste($mes, $anio, (int) $id)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Este período ya está registrado'
            ]);
        }

        if ($this->periodoModel->update($id, [
            'mes' => $mes,
            'año' => $anio
        ])) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Período actualizado correctamente'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'No se pudo actualizar el período',
            'errors' => $this->periodoModel->errors()
        ]);
    }

    public function getPeriodoById($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Invalid request']);
        }

        $periodo = $this->periodoModel->find($id);

        if (!$periodo) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Período no encontrado'
            ]);
        }

        $periodo['periodo'] = sprintf(
            '%04d-%02d',
            (int) $periodo['año'],
            (int) $periodo['mes']
        );
        $periodo['editable'] = $this->esPeriodoActualOFuturo(
            (int) $periodo['mes'],
            (int) $periodo['año']
        );

        return $this->response->setJSON([
            'success' => true,
            'data' => $periodo
        ]);
    }

    public function getData()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Invalid request']);
        }

        $periodos = $this->periodoModel->getAllPeriodos();
        $data = [];

        foreach ($periodos as $periodo) {
            $mes = (int) $periodo['mes'];
            $anio = (int) $periodo['año'];

            $data[] = [
                'id_periodo' => $periodo['id_periodo'],
                'mes' => $mes,
                'año' => $anio,
                'periodo' => sprintf('%04d-%02d', $anio, $mes),
                'nombre_periodo' => $this->nombreMes($mes) . ' ' . $anio,
                'creado_el' => $periodo['creado_el'] ?? '',
                'editable' => $this->esPeriodoActualOFuturo($mes, $anio),
                'acciones' => $periodo['id_periodo']
            ];
        }

        return $this->response->setJSON(['data' => $data]);
    }

    private function esPeriodoActualOFuturo($mes, $anio): bool
    {
        $valorPeriodo = ((int) $anio * 100) + (int) $mes;
        $valorActual = ((int) date('Y') * 100) + (int) date('n');

        return $valorPeriodo >= $valorActual;
    }

    private function nombreMes($mes): string
    {
        $meses = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre'
        ];

        return $meses[(int) $mes] ?? '';
    }
}
