<?php

class Logic
{

    function __construct()
    {
    }

    public function process(string $numbers, ?string $columnsMax): array
    {
        $days = explode("\n", $numbers);

        if (empty($columnsMax)) {
            $columnsMax = $this->defaultColumns(count($days));
        } else {
            $columnsMax = explode(" ", $columnsMax);
        }

        $resultDays = [];
        $report = [];

        foreach ($days as $keyDay => $day) {
            $materials = explode(" ", trim($day));

            $resultMaterials = $this->resultMaterials($materials, $columnsMax, $keyDay);

            $resultDays = $this->resultDays($resultMaterials);

            $report[] = ["Materials" => $resultMaterials, "Days" => $resultDays, "Total" => reset($resultDays)];
        }
        return $report;
    }

    private function defaultColumns(int $numberColumns): array
    {
        $columns = [];
        for ($i = 0; $i < $numberColumns; $i++) {
            $columns[] = 3;
        }
        return $columns;
    }

    private function resultMaterials(array $materials, array $columnsMax, int $keyDay): array
    {
        $resultMaterials = [];
        foreach ($materials as $material) {
            $material = $this->convertCommaToDot($material); // Convertir comas a puntos
            
            // Separa la parte decimal del número
            $decimal = fmod($material, 1);
            $integer = $material - $decimal;

            if ($integer < 61) {
                $resultMaterials[] = [0 => $material, (rand(1, $columnsMax[$keyDay])) => $material];
            } elseif ($integer < 200 || $columnsMax[$keyDay] < 3) {
                $splitOne = round(($integer - (rand(3, 9))) / 2, 0, PHP_ROUND_HALF_UP);
                $splitTwo = $integer - $splitOne;

                do {
                    $columnFirst = rand(1, $columnsMax[$keyDay]);
                    $columnSecond = rand(1, $columnsMax[$keyDay]);
                } while ($columnFirst == $columnSecond);

                $resultMaterials[] = [0 => $material, $columnFirst => $splitOne + $decimal, $columnSecond => $splitTwo];
            } else {
                $splitTemp = round(($integer) / 3, 0, PHP_ROUND_HALF_UP);
                $splitOne = $splitTemp - rand(5, 12);
                $splitTwo = $splitTemp + rand(5, 12);
                $splitThree = $integer - ($splitOne + $splitTwo);

                $resultMaterials[] = [0 => $material, 1 => $splitOne + $decimal, 2 => $splitTwo, 3 => $splitThree];
            }
        }
        return $resultMaterials;
    }

    private function resultDays(array $resultMaterials): array
    {
        $resultDays = [];
        foreach ($resultMaterials as $resultMaterial) {
            foreach ($resultMaterial as $key => $value) {
                if (!isset($resultDays[$key])) {
                    $resultDays[$key] = 0.0; // Inicializar en 0.0
                }
                $resultDays[$key] += floatval($value); // Sumar valores como decimales
            }
        }
        return $resultDays;
    }

    private function convertCommaToDot($number)
    {
        return str_replace(',', '.', $number);
    }
}
