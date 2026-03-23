<?php
declare(strict_types=1);

namespace App\Service;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class ExcelExportService
{
    /**
     * Export attendance data to Excel with photos
     */
    public function exportAsistencias($asistencias)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Reporte de Asistencia');

        // Headers with Rol column
        $headers = ['Usuario', 'DNI', 'Rol', 'Tipo', 'Fecha', 'Hora', 'Ubicación (GPS)', 'Foto'];
        foreach ($headers as $col => $header) {
            $sheet->setCellValue([$col + 1, 1], $header);
        }
        
        // Style header row
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        $sheet->getStyle('A1:H1')->applyFromArray($headerStyle);

        $rowNum = 2;
        foreach ($asistencias as $asistencia) {
            $sheet->setCellValue([1, $rowNum], $asistencia->usuario->nombre ?? 'N/A');
            $sheet->setCellValue([2, $rowNum], $asistencia->dni_verificado ?? '');
            $sheet->setCellValue([3, $rowNum], $asistencia->usuario->rol ?? 'TRABAJADOR');
            $sheet->setCellValue([4, $rowNum], $asistencia->tipo);
            $sheet->setCellValue([5, $rowNum], $asistencia->fecha->format('d/m/Y'));
            $sheet->setCellValue([6, $rowNum], $asistencia->hora->format('H:i:s'));
            $sheet->setCellValue([7, $rowNum], $asistencia->latitud . ', ' . $asistencia->longitud);

            // Insert Image
            if ($asistencia->foto_url && file_exists(WWW_ROOT . $asistencia->foto_url)) {
                $drawing = new Drawing();
                $drawing->setName('Foto Asistencia');
                $drawing->setDescription('Foto');
                $drawing->setPath(WWW_ROOT . $asistencia->foto_url);
                $drawing->setHeight(50);
                $drawing->setCoordinates('H' . $rowNum);
                $drawing->setWorksheet($sheet);
                
                $sheet->getRowDimension($rowNum)->setRowHeight(40);
            }

            $rowNum++;
        }

        // Auto size columns
        foreach (range(1, 7) as $col) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($col))->setAutoSize(true);
        }
        $sheet->getColumnDimension('H')->setWidth(15);

        return $spreadsheet;
    }
    public function exportUsuarios($usuarios)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Lista de Usuarios');

        // Headers
        $headers = ['Nombre', 'DNI', 'Usuario', 'Rol', 'Correo', 'Celular', 'Fecha Registro'];
        foreach ($headers as $col => $header) {
            $sheet->setCellValue([$col + 1, 1], $header);
        }

        // Style header row
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        $sheet->getStyle('A1:G1')->applyFromArray($headerStyle);

        $rowNum = 2;
        foreach ($usuarios as $usuario) {
            $sheet->setCellValue([1, $rowNum], $usuario->nombre);
            $sheet->setCellValue([2, $rowNum], $usuario->dni);
            $sheet->setCellValue([3, $rowNum], $usuario->usuario);
            $sheet->setCellValue([4, $rowNum], $usuario->rol);
            $sheet->setCellValue([5, $rowNum], $usuario->correo);
            $sheet->setCellValue([6, $rowNum], $usuario->celular);
            $sheet->setCellValue([7, $rowNum], $usuario->created ? $usuario->created->format('d/m/Y') : '');
            $rowNum++;
        }

        // Auto size columns
        foreach (range(1, 7) as $col) {
             $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($col))->setAutoSize(true);
        }

        return $spreadsheet;
    }
}
