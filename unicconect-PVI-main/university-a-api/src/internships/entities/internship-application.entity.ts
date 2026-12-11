import {
    Column,
    CreateDateColumn,
    Entity,
    JoinColumn,
    ManyToOne,
    PrimaryGeneratedColumn,
} from 'typeorm';

import { StudentEntity } from '../../students/entities/students.entity';

export enum Modalidad {
    PRESENCIAL = 'PRESENCIAL',
    REMOTA = 'REMOTA',
    HIBRIDA = 'HIBRIDA',
}

export enum EstadoSolicitud {
    PENDIENTE = 'PENDIENTE',
    APROBADA = 'APROBADA',
    RECHAZADA = 'RECHAZADA',
}

@Entity('internship_applications')
export class InternshipApplication {

    @PrimaryGeneratedColumn()
    id: number;

    @Column({ length: 40 })
    matricula: string;

    @Column({ length: 150 })
    empresa: string;

    @Column({ length: 100 })
    area: string;

    @Column({ type: 'int' })
    horas: number;

    @Column({ type: 'enum', enum: Modalidad })
    modalidad: Modalidad;

    @Column({
        type: 'enum',
        enum: EstadoSolicitud,
        default: EstadoSolicitud.PENDIENTE,
    })
    estado: EstadoSolicitud;

    @CreateDateColumn({ type: 'timestamptz' })
    fechaSolicitud: Date;

    // Clave foránea: la matrícula debe existir en la tabla students
    @ManyToOne(() => StudentEntity, { onDelete: 'CASCADE', onUpdate: 'CASCADE' })
    @JoinColumn({ name: 'matricula', referencedColumnName: 'matricula' })
    student?: StudentEntity;
}
