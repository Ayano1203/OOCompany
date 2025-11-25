<?php

class HTMLHelper
{
    public static function buildTable(array $headers, array $data): string
    {
        $htmlContent = '<table>';
        $htmlContent .= '<tr>';
        foreach($headers as $header){
            $htmlContent .= '<th>'.$header.'</th>';
        }
        $htmlContent .= '</tr>';
        foreach($data as $department) {
            $htmlContent .= '<tr>';
                $htmlContent .= '<td>' . $department->getId() . '</td>';
                $htmlContent .= '<td>' . $department->getName() . '</td>';
                $htmlContent .= '<td><a href="index.php?entity=department&action=delete&id=' . $department->getId() . '"><button>Löschen</button></a>' . '</td>';
                $htmlContent .= '<td><a href="index.php?entity=department&action=showUpdate&id=' . $department->getId() . '"><button>Ändern</button></a>' . '</td>';
                $htmlContent .= '</tr>';
        }
        $htmlContent .= '</table>';
    return $htmlContent;
    }

}