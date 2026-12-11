import { Body, Controller, Post } from '@nestjs/common';

import { CreateInternshipDto } from './dto/create-internship.dto';
import { InternshipsService } from './internships.service';

@Controller('internships')
export class InternshipsController {
    constructor(private readonly internshipsService: InternshipsService) {}

    @Post()
    create(@Body() data: CreateInternshipDto) {
        return this.internshipsService.create(data);
    }
}
