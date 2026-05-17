<?php
/**
 * Export Service
 * Handles data export to Excel, PDF, and CSV formats
 */

class ExportService {
    
    /**
     * Export data to Excel (XLSX)
     */
    public function exportToExcel($data, $filename, $columns = []) {
        // Set headers for Excel download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '_' . date('Y-m-d') . '.xlsx"');
        header('Cache-Control: max-age=0');
        
        // If no columns specified, use array keys from first row
        if (empty($columns) && !empty($data)) {
            $columns = array_keys($data[0]);
        }
        
        // Create Excel XML
        $output = $this->generateExcelXML($data, $columns, $filename);
        
        echo $output;
        exit();
    }
    
    /**
     * Export data to PDF
     */
    public function exportToPDF($data, $filename, $columns = [], $title = '') {
        // Set headers for PDF download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '_' . date('Y-m-d') . '.pdf"');
        header('Cache-Control: max-age=0');
        
        // If no columns specified, use array keys from first row
        if (empty($columns) && !empty($data)) {
            $columns = array_keys($data[0]);
        }
        
        // Generate HTML for PDF
        $html = $this->generatePDFHTML($data, $columns, $title ?: $filename);
        
        // Use DOMPDF or similar library
        // For now, we'll output simple HTML that browsers can print to PDF
        echo $html;
        exit();
    }
    
    /**
     * Export data to CSV
     */
    public function exportToCSV($data, $filename, $columns = []) {
        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '_' . date('Y-m-d') . '.csv"');
        header('Cache-Control: max-age=0');
        
        // Open output stream
        $output = fopen('php://output', 'w');
        
        // Add BOM for Excel UTF-8 compatibility
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        
        // If no columns specified, use array keys from first row
        if (empty($columns) && !empty($data)) {
            $columns = array_keys($data[0]);
        }
        
        // Add header row
        if (!empty($columns)) {
            // If columns is associative, use values (display names)
            if (array_keys($columns) !== range(0, count($columns) - 1)) {
                fputcsv($output, array_values($columns));
            } else {
                fputcsv($output, $columns);
            }
        }
        
        // Add data rows
        foreach ($data as $row) {
            $rowData = [];
            foreach ($columns as $key => $label) {
                $fieldKey = is_int($key) ? $label : $key;
                $value = $row[$fieldKey] ?? '';
                
                // Format specific fields
                if (strpos($fieldKey, 'date') !== false && !empty($value)) {
                    $value = date('Y-m-d', strtotime($value));
                } elseif (strpos($fieldKey, 'percentage') !== false || strpos($fieldKey, 'recovery') !== false) {
                    $value = number_format($value, 2) . '%';
                } elseif (is_numeric($value) && strpos($fieldKey, 'qty') !== false || strpos($fieldKey, 'kg') !== false) {
                    $value = number_format($value, 2);
                }
                
                $rowData[] = $value;
            }
            fputcsv($output, $rowData);
        }
        
        fclose($output);
        exit();
    }
    
    /**
     * Generate Excel-compatible XML
     */
    private function generateExcelXML($data, $columns, $title) {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<?mso-application progid="Excel.Sheet"?>';
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"';
        $xml .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        
        // Add styles
        $xml .= '<Styles>';
        $xml .= '<Style ss:ID="Header">';
        $xml .= '<Font ss:Bold="1" ss:Size="12"/>';
        $xml .= '<Interior ss:Color="#3498db" ss:Pattern="Solid"/>';
        $xml .= '</Style>';
        $xml .= '<Style ss:ID="Number">';
        $xml .= '<NumberFormat ss:Format="#,##0.00"/>';
        $xml .= '</Style>';
        $xml .= '<Style ss:ID="Percent">';
        $xml .= '<NumberFormat ss:Format="0.00%"/>';
        $xml .= '</Style>';
        $xml .= '</Styles>';
        
        // Worksheet
        $xml .= '<Worksheet ss:Name="' . htmlspecialchars($title) . '">';
        $xml .= '<Table>';
        
        // Column widths
        foreach ($columns as $column) {
            $xml .= '<Column ss:Width="150"/>';
        }
        
        // Header row
        $xml .= '<Row ss:StyleID="Header">';
        foreach ($columns as $column) {
            $displayName = is_int(array_search($column, $columns)) ? $column : $column;
            $displayName = ucwords(str_replace('_', ' ', $displayName));
            $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($displayName) . '</Data></Cell>';
        }
        $xml .= '</Row>';
        
        // Data rows
        foreach ($data as $row) {
            $xml .= '<Row>';
            foreach ($columns as $key => $label) {
                $fieldKey = is_int($key) ? $label : $key;
                $value = $row[$fieldKey] ?? '';
                
                if (is_numeric($value) && strpos($fieldKey, 'percentage') !== false) {
                    $xml .= '<Cell ss:StyleID="Percent"><Data ss:Type="Number">' . ($value / 100) . '</Data></Cell>';
                } elseif (is_numeric($value)) {
                    $xml .= '<Cell ss:StyleID="Number"><Data ss:Type="Number">' . $value . '</Data></Cell>';
                } else {
                    $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($value) . '</Data></Cell>';
                }
            }
            $xml .= '</Row>';
        }
        
        $xml .= '</Table>';
        $xml .= '</Worksheet>';
        $xml .= '</Workbook>';
        
        return $xml;
    }
    
    /**
     * Generate HTML for PDF export
     */
    private function generatePDFHTML($data, $columns, $title) {
        $html = '<!DOCTYPE html>';
        $html .= '<html><head><meta charset="UTF-8">';
        $html .= '<title>' . htmlspecialchars($title) . '</title>';
        $html .= '<style>';
        $html .= '
            body { font-family: Arial, sans-serif; margin: 20px; }
            h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th { background-color: #3498db; color: white; padding: 10px; text-align: left; }
            td { padding: 8px; border-bottom: 1px solid #ddd; }
            tr:nth-child(even) { background-color: #f9f9f9; }
            .footer { margin-top: 30px; font-size: 12px; color: #999; text-align: center; }
        ';
        $html .= '</style></head><body>';
        
        $html .= '<h1>' . htmlspecialchars($title) . '</h1>';
        $html .= '<p>Generated on: ' . date('F d, Y H:i:s') . '</p>';
        
        $html .= '<table>';
        
        // Header row
        $html .= '<thead><tr>';
        foreach ($columns as $key => $label) {
            $displayName = is_int($key) ? ucwords(str_replace('_', ' ', $label)) : $label;
            $html .= '<th>' . htmlspecialchars($displayName) . '</th>';
        }
        $html .= '</tr></thead>';
        
        // Data rows
        $html .= '<tbody>';
        foreach ($data as $row) {
            $html .= '<tr>';
            foreach ($columns as $key => $label) {
                $fieldKey = is_int($key) ? $label : $key;
                $value = $row[$fieldKey] ?? '';
                
                // Format values
                if (is_numeric($value) && strpos($fieldKey, 'percentage') !== false) {
                    $value = number_format($value, 2) . '%';
                } elseif (is_numeric($value)) {
                    $value = number_format($value, 2);
                } elseif (strpos($fieldKey, 'date') !== false && !empty($value)) {
                    $value = date('M d, Y', strtotime($value));
                }
                
                $html .= '<td>' . htmlspecialchars($value) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody>';
        
        $html .= '</table>';
        
        $html .= '<div class="footer">';
        $html .= 'Production Management System - Confidential';
        $html .= '</div>';
        
        $html .= '</body></html>';
        
        return $html;
    }
    
    /**
     * Export SMR report data with formatted columns
     */
    public function exportSMRReport($data, $format = 'excel') {
        $columns = [
            'production_date' => 'Production Date',
            'smr_rr_number' => 'RR Number',
            'supplier_name' => 'Supplier',
            'product_name' => 'Product',
            'qty_processed_less_rip' => 'Qty Processed (KG)',
            'natural_ripe_qty' => 'Natural Ripe (KG)',
            'bip_qty' => 'BIP (KG)',
            'percentage_recovery' => 'Recovery %',
            'remarks' => 'Remarks',
            'created_at' => 'Date Created'
        ];
        
        $filename = 'SMR_Report_' . date('Y-m-d_His');
        
        switch ($format) {
            case 'excel':
                $this->exportToExcel($data, $filename, $columns);
                break;
            case 'pdf':
                $this->exportToPDF($data, $filename, $columns, 'SMR - Supplier Monitoring Report');
                break;
            case 'csv':
                $this->exportToCSV($data, $filename, $columns);
                break;
        }
    }
    
    /**
     * Export IPR report data
     */
    public function exportIPRReport($data, $format = 'excel') {
        $columns = [
            'production_date' => 'Production Date',
            'supplier_name' => 'Supplier',
            'tibaginol_kg' => 'Tibaginol (KG)',
            'bruises_kg' => 'Bruises (KG)',
            'waste_kg' => 'Waste (KG)',
            'piyasot_kg' => 'Piyasot (KG)',
            'total_rejection' => 'Total Rejection',
            'overall_total' => 'Overall Total'
        ];
        
        $filename = 'IPR_Report_' . date('Y-m-d_His');
        
        switch ($format) {
            case 'excel':
                $this->exportToExcel($data, $filename, $columns);
                break;
            case 'csv':
                $this->exportToCSV($data, $filename, $columns);
                break;
        }
    }
    
    /**
     * Generic export function for any report type
     */
    public function exportReport($data, $reportType, $format = 'excel') {
        switch ($reportType) {
            case 'SMR':
                $this->exportSMRReport($data, $format);
                break;
            case 'IPR':
                $this->exportIPRReport($data, $format);
                break;
            default:
                $filename = $reportType . '_Report_' . date('Y-m-d_His');
                $this->exportToCSV($data, $filename);
        }
    }
}