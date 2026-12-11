import {
    ConflictException,
    Inject,
    Injectable,
    NotFoundException,
    UnprocessableEntityException,
} from '@nestjs/common';

import { StudentsService } from '../students/students.service';
import type { CreateInternshipDto } from './dto/create-internship.dto';
import type { UpdateStatusDto } from './dto/update-status.dto';
import { EstadoSolicitud } from './entities/internship-application.entity';
import { INTERNSHIPS_REPOSITORY } from './repository/internships.repository.interface';
import type { InternshipsRepository } from './repository/internships.repository.interface';

@Injectable()
export class InternshipsService {
    constructor(
        @Inject(INTERNSHIPS_REPOSITORY)
        private readonly repository: InternshipsRepository,
        private readonly studentsService: StudentsService,
    ) {}

    async create(data: CreateInternshipDto) {
        // RN01: lanza 404 si la matrícula no existe
        const student = await this.studentsService.findByEnrollment(data.matricula);

        // RN02
        if (student.estado !== 'ACTIVO') {
            throw new UnprocessableEntityException(
                `El estudiante debe estar ACTIVO (estado actual: ${student.estado})`,
            );
        }
        // RN03
        if (student.semestre < 5) {
            throw new UnprocessableEntityException(
                'El estudiante debe cursar quinto semestre o superior',
            );
        }
        // RN04
        if (student.promedio < 80) {
            throw new UnprocessableEntityException(
                'El estudiante debe tener un promedio igual o superior a 80',
            );
        }
        // RN07
        if (await this.repository.hasOpenApplication(data.matricula)) {
            throw new ConflictException(
                'Ya existe una solicitud PENDIENTE o APROBADA para esta matrícula',
            );
        }

        return this.repository.create(data);
    }

    findAll() {
        return this.repository.findAll();
    }

    async findById(id: number) {
        const application = await this.repository.findById(id);

        if (!application) {
            throw new NotFoundException(`Solicitud con id ${id} no encontrada`);
        }

        return application;
    }

    async findByMatricula(matricula: string) {
        // 404 si el estudiante no existe; lista vacía si no tiene solicitudes
        await this.studentsService.findByEnrollment(matricula);
        return this.repository.findByMatricula(matricula);
    }

    async updateStatus(id: number, { estado }: UpdateStatusDto) {
        const application = await this.findById(id);

        // Solo se puede cambiar una solicitud PENDIENTE
        if (application.estado !== EstadoSolicitud.PENDIENTE) {
            throw new ConflictException(
                `La solicitud ya está ${application.estado} y no puede cambiar de estado`,
            );
        }

        return this.repository.updateStatus(id, estado);
    }
}
