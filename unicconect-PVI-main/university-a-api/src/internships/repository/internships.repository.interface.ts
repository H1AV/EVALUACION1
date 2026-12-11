import type { CreateInternshipDto } from '../dto/create-internship.dto';
import type { EstadoSolicitud, InternshipApplication } from '../entities/internship-application.entity';

export const INTERNSHIPS_REPOSITORY = Symbol('INTERNSHIPS_REPOSITORY');

export interface InternshipsRepository {
    create(data: CreateInternshipDto): Promise<InternshipApplication>;
    hasOpenApplication(matricula: string): Promise<boolean>;
    findAll(): Promise<InternshipApplication[]>;
    findById(id: number): Promise<InternshipApplication | null>;
    findByMatricula(matricula: string): Promise<InternshipApplication[]>;
    updateStatus(id: number, estado: EstadoSolicitud): Promise<InternshipApplication | null>;
}
