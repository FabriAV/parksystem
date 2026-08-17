<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TipoHorarioModel;
use App\Models\PeriodoModel;
use App\Models\HorarioModel;
use App\Models\UsuarioModel;

class HorarioController extends BaseController
{
    protected $periodoModel;
    protected $horarioModel;
    protected $tipoHorarioModel;
    protected $usuarioModel;



    public function __construct()
    {
        $this->horarioModel = new HorarioModel();
        $this->periodoModel = new PeriodoModel();
        $this->tipoHorarioModel = new TipoHorarioModel();
        $this->usuarioModel = new UsuarioModel();
    }
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $data = $this->viewData([
            'title' => 'Gestión de Periodos y Horarios',
            'tipo_horario' => $this->tipoHorarioModel->getAllTipoHorario(),
            'periodo' => $this->periodoModel->getAllPeriodos(),
            'usuarios' => $this->usuarioModel->getUsuariosActivos()
        ]);

        return view('horarios/index', $data);
    }

    public function crear()
    {
        if ($this->request->isAJAX()) {
            $rules = [
                'hora_inicio' => 'required',
                'hora_final' => 'required',
                'id_tipo_horario' => 'required|is_not_unique[tipo_horario.id_tipo_horario]',
                'id_periodo' => 'required|is_not_unique[periodo.id_periodo]',
                'id_usuario' => 'required|is_not_unique[usuario.id_usuario]',
            ];

            $messages = [
                'hora_inicio' => [
                    'required' => 'La hora de inicio es obligatoria'
                ],
                'hora_final' => [
                    'required' => 'La hora final es obligatoria'
                ],
                'id_tipo_horario' => [
                    'required' => 'Debes seleccionar un tipo de horario',
                    'is_not_unique' => 'El tipo de horario seleccionado no existe'
                ],
                'id_periodo' => [
                    'required' => 'Debes seleccionar un período',
                    'is_not_unique' => 'El período seleccionado no existe'
                ],
                'id_usuario' => [
                    'required' => 'Debes seleccionar un usuario',
                    'is_not_unique' => 'El usuario seleccionado no existe'
                ]
            ];

            if (!$this->validate($rules, $messages)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $this->validator->getErrors()
                ]);
            }

            $horaInicio = $this->request->getPost('hora_inicio');
            $horaFinal = $this->request->getPost('hora_final');

            if (!$this->horaInicioEsAnterior($horaInicio, $horaFinal)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'La hora de inicio debe ser anterior a la hora final'
                ]);
            }

            $periodo = $this->periodoModel->find(
                $this->request->getPost('id_periodo')
            );

            $valorPeriodo = ((int) $periodo['año'] * 100) + (int) $periodo['mes'];
            $valorActual = ((int) date('Y') * 100) + (int) date('n');

            if ($valorPeriodo < $valorActual) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No se pueden crear horarios en un período pasado'
                ]);
            }

            $idUsuario = $this->request->getPost('id_usuario');
            $idPeriodo = $this->request->getPost('id_periodo');

            if ($this->horarioModel->existeHorarioUsuarioPeriodo(
                $idUsuario,
                $idPeriodo
            )) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'El usuario ya tiene un horario en este período'
                ]);
            }

            $data = [
                'hora_inicio' => $this->request->getPost('hora_inicio'),
                'hora_final' => $this->request->getPost('hora_final'),
                'id_tipo_horario' => $this->request->getPost('id_tipo_horario'),
                'id_periodo' => $this->request->getPost('id_periodo'),
                'id_usuario' => $this->request->getPost('id_usuario')
            ];

            if ($this->horarioModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Horario creado correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al crear horario',
                    'errors' => $this->horarioModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function editar($id)
    {
        if ($this->request->isAJAX()) {
            $horario = $this->horarioModel->find($id);

            if (!$horario) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Horario no encontrado'
                ]);
            }

            $periodoOriginal = $this->periodoModel->find($horario['id_periodo']);
            $valorPeriodoOriginal = ((int) $periodoOriginal['año'] * 100)
                + (int) $periodoOriginal['mes'];
            $valorActual = ((int) date('Y') * 100) + (int) date('n');

            if ($valorPeriodoOriginal < $valorActual) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No se puede editar un horario de un período pasado'
                ]);
            }

            $rules = [
                'hora_inicio' => 'required',
                'hora_final' => 'required',
                'id_tipo_horario' => 'required|is_not_unique[tipo_horario.id_tipo_horario]',
                'id_periodo' => 'required|is_not_unique[periodo.id_periodo]',
                'id_usuario' => 'required|is_not_unique[usuario.id_usuario]'
            ];

            $messages = [
                'hora_inicio' => [
                    'required' => 'El código es obligatorio',
                    'is_unique' => 'Este código ya está registrado'
                ],
                'hora_final' => [
                    'required' => 'Debes seleccionar una zona',
                    'is_not_unique' => 'La zona seleccionada no existe'
                ],
                'id_tipo_horario' => [
                    'required' => 'Debes seleccionar una categoría',
                    'is_not_unique' => 'La categoría seleccionada no existe'
                ]
            ];

            if (!$this->validate($rules, $messages)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $this->validator->getErrors()
                ]);
            }

            $horaInicio = $this->request->getPost('hora_inicio');
            $horaFinal = $this->request->getPost('hora_final');

            if (!$this->horaInicioEsAnterior($horaInicio, $horaFinal)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'La hora de inicio debe ser anterior a la hora final'
                ]);
            }

            $periodoDestino = $this->periodoModel->find(
                $this->request->getPost('id_periodo')
            );
            $valorPeriodoDestino = ((int) $periodoDestino['año'] * 100)
                + (int) $periodoDestino['mes'];

            if ($valorPeriodoDestino < $valorActual) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No se puede mover el horario hacia un período pasado'
                ]);
            }

            $idUsuario = $this->request->getPost('id_usuario');
            $idPeriodo = $this->request->getPost('id_periodo');

            if ($this->horarioModel->existeHorarioUsuarioPeriodo(
                $idUsuario,
                $idPeriodo,
                $id
            )) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'El usuario ya tiene otro horario en este período'
                ]);
            }

            $data = [
                'hora_inicio' => $this->request->getPost('hora_inicio'),
                'hora_final' => $this->request->getPost('hora_final'),
                'id_tipo_horario' => $this->request->getPost('id_tipo_horario'),
                'id_periodo' => $this->request->getPost('id_periodo'),
                'id_usuario' => $this->request->getPost('id_usuario')
            ];

            if ($this->horarioModel->update($id, $data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Ubicación actualizada correctamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al actualizar horario',
                    'errors' => $this->horarioModel->errors()
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    public function getHorarioByPeriodo($idPeriodo)
    {
        if ($this->request->isAJAX()) {
            $horarios = $this->horarioModel->getHorarioByPeriodo($idPeriodo);
            $data = [];

            foreach ($horarios as $horario) {
                $horario['acciones'] = $horario['id_horario'];
                $data[] = $horario;
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Solicitud inválida'
        ]);
    }
    public function getHorarioById($id)
    {
        if ($this->request->isAJAX()) {
            $horario = $this->horarioModel->find($id);

            if ($horario) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => $horario
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Ubicación no encontrada'
                ]);
            }
        }
        return $this->response->setJSON(['error' => 'Invalid request']);
    }
    private function horaInicioEsAnterior($horaInicio, $horaFinal): bool
    {
        return strtotime($horaInicio) < strtotime($horaFinal);
    }
}
