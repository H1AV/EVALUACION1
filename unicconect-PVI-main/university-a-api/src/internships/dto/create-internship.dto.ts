import { Transform } from 'class-transformer';
import { IsEnum, IsInt, IsNotEmpty, IsString, Max, MaxLength, Min } from 'class-validator';

import { Modalidad } from '../entities/internship-application.entity';

// Quita espacios para que "   " cuente como vacío
const trim = ({ value }: { value: unknown }) =>
    typeof value === 'string' ? value.trim() : value;

export class CreateInternshipDto {

    @Transform(trim)
    @IsString()
    @IsNotEmpty()
    @MaxLength(40)
    matricula: string;

    @Transform(trim)
    @IsString()
    @IsNotEmpty({ message: 'La empresa no puede estar vacía' })
    @MaxLength(150)
    empresa: string;

    @Transform(trim)
    @IsString()
    @IsNotEmpty({ message: 'El área no puede estar vacía' })
    @MaxLength(100)
    area: string;

    // RN05
    @IsInt()
    @Min(120, { message: 'La duración mínima es de 120 horas' })
    @Max(480, { message: 'La duración máxima es de 480 horas' })
    horas: number;

    @IsEnum(Modalidad, { message: 'La modalidad debe ser PRESENCIAL, REMOTA o HIBRIDA' })
    modalidad: Modalidad;
}
