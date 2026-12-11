import type { CreateInternshipDto } from '../dto/create-internship.dto';
import type { InternshipApplication } from '../entities/internship-application.entity';

export const INTERNSHIPS_REPOSITORY = Symbol('INTERNSHIPS_REPOSITORY');

export interface InternshipsRepository {
    create(data: CreateInternshipDto): Promise<InternshipApplication>;
    hasOpenApplication(matricula: string): Promise<boolean>;
}
