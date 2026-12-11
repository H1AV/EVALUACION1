import { Injectable } from '@nestjs/common';
import { InjectRepository } from '@nestjs/typeorm';
import { In, Repository } from 'typeorm';

import type { CreateInternshipDto } from '../dto/create-internship.dto';
import { EstadoSolicitud, InternshipApplication } from '../entities/internship-application.entity';
import type { InternshipsRepository } from './internships.repository.interface';

@Injectable()
export class TypeOrmInternshipsRepository implements InternshipsRepository {
    constructor(
        @InjectRepository(InternshipApplication)
        private readonly repository: Repository<InternshipApplication>,
    ) {}

    create(data: CreateInternshipDto): Promise<InternshipApplication> {
        return this.repository.save(
            this.repository.create({ ...data, estado: EstadoSolicitud.PENDIENTE }),
        );
    }

    hasOpenApplication(matricula: string): Promise<boolean> {
        return this.repository.existsBy({
            matricula,
            estado: In([EstadoSolicitud.PENDIENTE, EstadoSolicitud.APROBADA]),
        });
    }
}
