
import { Component, signal } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { HttpClient } from '@angular/common/http';

interface Medico {
  id: number;
  cedula: string;
  nombres: string;
  apellidos: string;
  telefono: string;
  consultorio: string;
}

interface Especialidad {
  id: number;
  nombre: string;
  descripcion: string;
}

interface Asignacion {
  id_medico: number;
  id_especialidad: number;
}

@Component({
  selector: 'app-medicos',
  imports: [FormsModule],
  templateUrl: './medicos.html',
  styleUrl: './medicos.css'
})
export class Medicos {

  pestana = signal('medicos');

  constructor(private http: HttpClient) {
    this.cargarMedicos();
    this.cargarEspecialidades();
    this.cargarAsignaciones();
  }

  medicos = signal<Medico[]>([]);
  especialidades = signal<Especialidad[]>([]);
  asignaciones = signal<Asignacion[]>([]);

  mostrarFormularioMedico = false;
  mostrarFormularioEspecialidad = false;

  medicoEditando: number | null = null;
  especialidadEditando: number | null = null;

  cedula = '';
  nombres = '';
  apellidos = '';
  telefono = '';
  consultorio = '';
  idUsuario = 1;
  idConsultorio = 1;

  nombreEspecialidad = '';
  descripcionEspecialidad = '';

  medicoSeleccionado = 1;
  especialidadSeleccionada = 1;

  cargarMedicos() {
    this.http.get<any[]>('http://localhost:8000/backend/M3_Medicos/api/api_medicos.php')
      .subscribe({
        next: (datos) => {
          this.medicos.set(
            datos.map(medico => ({
              id: Number(medico.id_medico),
              cedula: medico.cedula,
              nombres: medico.nombres,
              apellidos: medico.apellidos,
              telefono: medico.telefono,
              consultorio: medico.consultorio || ''
            }))
          );
        },
        error: (error) => {
          console.error('Error al cargar médicos:', error);
          alert('No se pudieron cargar los médicos.');
        }
      });
  }

  cargarEspecialidades() {
    this.http.get<any[]>('http://localhost:8000/backend/M3_Medicos/api/api_especialidades.php')
      .subscribe({
        next: (datos) => {
          this.especialidades.set(
            datos.map(especialidad => ({
              id: Number(especialidad.id_especialidad),
              nombre: especialidad.nombre,
              descripcion: especialidad.descripcion
            }))
          );
        },
        error: (error) => {
          console.error('Error al cargar especialidades:', error);
          alert('No se pudieron cargar las especialidades.');
        }
      });
  }

  cargarAsignaciones() {
    this.http.get<Asignacion[]>(
      'http://localhost:8000/backend/M3_Medicos/api/api_asignaciones.php'
    ).subscribe({
      next: (datos) => {
        this.asignaciones.set(datos);
      },
      error: (error) => {
        console.error('Error al cargar asignaciones:', error);
        alert('No se pudieron cargar las asignaciones.');
      }
    });
  }

  cambiarPestana(nombre: string) {
    this.pestana.set(nombre);
  }

  nuevoMedico() {
    this.limpiarFormularioMedico();
    this.medicoEditando = null;
    this.mostrarFormularioMedico = true;
  }

  guardarMedico() {
    if (!this.cedula || !this.nombres || !this.apellidos || !this.telefono) {
      alert('Completa todos los campos del médico.');
      return;
    }

    if (this.medicoEditando !== null) {
      this.http.post<any>(
        'http://localhost:8000/backend/M3_Medicos/api/api_editar_medico.php',
        {
          id_medico: this.medicoEditando,
          id_consultorio: Number(this.idConsultorio),
          cedula: this.cedula,
          nombres: this.nombres,
          apellidos: this.apellidos,
          telefono: this.telefono
        }
      ).subscribe({
        next: (respuesta) => {
          if (respuesta.success) {
            alert('Médico actualizado correctamente.');
            this.cargarMedicos();
            this.mostrarFormularioMedico = false;
            this.limpiarFormularioMedico();
            this.medicoEditando = null;
          } else {
            alert('No se pudo actualizar el médico.');
          }
        },
        error: (error) => {
          console.error(error);
          alert(error.error?.error || 'Error al actualizar el médico.');
        }
      });
      return;
    }

    this.http.post<any>(
      'http://localhost:8000/backend/M3_Medicos/api/api_registrar_medico.php',
      {
        id_usuario: Number(this.idUsuario),
        id_consultorio: Number(this.idConsultorio),
        cedula: this.cedula,
        nombres: this.nombres,
        apellidos: this.apellidos,
        telefono: this.telefono
      }
    ).subscribe({
      next: (respuesta) => {
        if (respuesta.success) {
          alert('Médico registrado correctamente.');
          this.cargarMedicos();
          this.mostrarFormularioMedico = false;
          this.limpiarFormularioMedico();
        } else {
          alert('No se pudo registrar el médico.');
        }
      },
      error: (error) => {
        console.error(error);
        alert(error.error?.error || 'Error al registrar el médico.');
      }
    });
  }

  editarMedico(medico: Medico) {
    this.medicoEditando = medico.id;
    this.cedula = medico.cedula;
    this.nombres = medico.nombres;
    this.apellidos = medico.apellidos;
    this.telefono = medico.telefono;
    this.consultorio = medico.consultorio;
    this.mostrarFormularioMedico = true;
  }

  eliminarMedico(id: number) {
    const confirmar = confirm('¿Estás seguro de eliminar este médico?');

    if (!confirmar) {
      return;
    }

    this.http.post<any>(
      'http://localhost:8000/backend/M3_Medicos/api/api_eliminar_medico.php',
      { id_medico: id }
    ).subscribe({
      next: (respuesta) => {
        if (respuesta.success) {
          alert('Médico eliminado correctamente.');
          this.cargarMedicos();
        } else {
          alert('No se pudo eliminar el médico.');
        }
      },
      error: (error) => {
        console.error(error);
        alert(error.error?.error || 'No se pudo eliminar el médico.');
      }
    });
  }

  limpiarFormularioMedico() {
    this.cedula = '';
    this.nombres = '';
    this.apellidos = '';
    this.telefono = '';
    this.consultorio = '';
    this.idUsuario = 2;
    this.idConsultorio = 1;
  }

  cancelarMedico() {
    this.mostrarFormularioMedico = false;
    this.medicoEditando = null;
    this.limpiarFormularioMedico();
  }

  nuevaEspecialidad() {
    this.limpiarFormularioEspecialidad();
    this.especialidadEditando = null;
    this.mostrarFormularioEspecialidad = true;
  }

  guardarEspecialidad() {
    if (!this.nombreEspecialidad.trim()) {
      alert('Escribe el nombre de la especialidad.');
      return;
    }

    if (this.especialidadEditando !== null) {
      this.http.post<any>(
        'http://localhost:8000/backend/M3_Medicos/api/api_editar_especialidad.php',
        {
          id_especialidad: this.especialidadEditando,
          nombre: this.nombreEspecialidad,
          descripcion: this.descripcionEspecialidad
        }
      ).subscribe({
        next: (respuesta) => {
          if (respuesta.success) {
            alert('Especialidad actualizada correctamente.');
            this.cargarEspecialidades();
            this.mostrarFormularioEspecialidad = false;
            this.limpiarFormularioEspecialidad();
            this.especialidadEditando = null;
          } else {
            alert('No se pudo actualizar la especialidad.');
          }
        },
        error: (error) => {
          console.error(error);
          alert(error.error?.error || 'Error al actualizar la especialidad.');
        }
      });
      return;
    }

    this.http.post<any>(
      'http://localhost:8000/backend/M3_Medicos/api/api_registrar_especialidad.php',
      {
        nombre: this.nombreEspecialidad,
        descripcion: this.descripcionEspecialidad
      }
    ).subscribe({
      next: (respuesta) => {
        if (respuesta.success) {
          alert('Especialidad registrada correctamente.');
          this.cargarEspecialidades();
          this.mostrarFormularioEspecialidad = false;
          this.limpiarFormularioEspecialidad();
        } else {
          alert('No se pudo registrar la especialidad.');
        }
      },
      error: (error) => {
        console.error(error);
        alert(error.error?.error || 'Error al registrar la especialidad.');
      }
    });
  }

  editarEspecialidad(especialidad: Especialidad) {
    this.especialidadEditando = especialidad.id;
    this.nombreEspecialidad = especialidad.nombre;
    this.descripcionEspecialidad = especialidad.descripcion;
    this.mostrarFormularioEspecialidad = true;
  }

  eliminarEspecialidad(id: number) {
    const confirmar = confirm('¿Estás seguro de eliminar esta especialidad?');

    if (!confirmar) {
      return;
    }

    this.http.post<any>(
      'http://localhost:8000/backend/M3_Medicos/api/api_eliminar_especialidad.php',
      { id_especialidad: id }
    ).subscribe({
      next: (respuesta) => {
        if (respuesta.success) {
          alert('Especialidad eliminada correctamente.');
          this.cargarEspecialidades();
          this.asignaciones.update(lista =>
            lista.filter(a => a.id_especialidad !== id)
          );
        } else {
          alert('No se pudo eliminar la especialidad.');
        }
      },
      error: (error) => {
        console.error(error);
        alert(error.error?.error || 'No se pudo eliminar la especialidad.');
      }
    });
  }

  limpiarFormularioEspecialidad() {
    this.nombreEspecialidad = '';
    this.descripcionEspecialidad = '';
  }

  cancelarEspecialidad() {
    this.mostrarFormularioEspecialidad = false;
    this.especialidadEditando = null;
    this.limpiarFormularioEspecialidad();
  }

  asignarEspecialidad() {
    if (!this.medicoSeleccionado || !this.especialidadSeleccionada) {
      alert('Selecciona un médico y una especialidad.');
      return;
    }

    const existe = this.asignaciones().some(
      a => a.id_medico === Number(this.medicoSeleccionado) &&
        a.id_especialidad === Number(this.especialidadSeleccionada)
    );

    if (existe) {
      alert('Esta especialidad ya está asignada al médico.');
      return;
    }

    this.http.post<any>(
      'http://localhost:8000/backend/M3_Medicos/api/api_asignar_especialidad.php',
      {
        id_medico: Number(this.medicoSeleccionado),
        id_especialidad: Number(this.especialidadSeleccionada)
      }
    ).subscribe({
      next: (respuesta) => {
        if (respuesta.success) {
          alert('Especialidad asignada correctamente.');
          this.cargarAsignaciones();
        } else {
          alert('No se pudo realizar la asignación.');
        }
      },
      error: (error) => {
        console.error(error);
        alert(error.error?.error || 'Error al asignar la especialidad.');
      }
    });
  }

  quitarAsignacion(idMedico: number, idEspecialidad: number) {
    const confirmar = confirm('¿Estás seguro de quitar esta asignación?');

    if (!confirmar) {
      return;
    }

    this.http.post<any>(
      'http://localhost:8000/backend/M3_Medicos/api/api_eliminar_asignacion.php',
      {
        id_medico: idMedico,
        id_especialidad: idEspecialidad
      }
    ).subscribe({
      next: (respuesta) => {
        if (respuesta.success) {
          alert('Asignación eliminada correctamente.');
          this.cargarAsignaciones();
        } else {
          alert('No se pudo eliminar la asignación.');
        }
      },
      error: (error) => {
        console.error(error);
        alert(error.error?.error || 'Error al quitar la asignación.');
      }
    });
  }

  especialidadesDeMedico(idMedico: number) {
    return this.asignaciones()
      .filter(a => a.id_medico === idMedico)
      .map(a => this.especialidades().find(e => e.id === a.id_especialidad))
      .filter(e => e !== undefined);
  }

  nombreMedico(id: number) {
    const medico = this.medicos().find(m => m.id === id);
    return medico ? `${medico.nombres} ${medico.apellidos}` : 'Médico';
  }

  nombreEspecialidadAsignada(id: number) {
    const especialidad = this.especialidades().find(e => e.id === id);
    return especialidad ? especialidad.nombre : 'Especialidad';
  }
}
