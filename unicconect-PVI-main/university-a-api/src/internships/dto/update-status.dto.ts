import { IsIn } from 'class-validator';

import { EstadoSolicitud } from '../entities/internship-application.entity';

export class UpdateStatusDto {

    @IsIn([EstadoSolicitud.APROBADA, EstadoSolicitud.RECHAZADA], {
        message: 'El estado debe ser APROBADA o RECHAZADA',
    })
    estado: EstadoSolicitud;
}
