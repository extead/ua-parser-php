<?php

namespace Extead\UAParser;

class Mapper
{
    public function rgx(&$rItem, $ua, $arrays)
    {
        for ($i = 0, $size = count($arrays); $i < $size; $i += 2) {
            foreach ($arrays[$i] as $pattern) {
                if (!preg_match($pattern, (string) $ua, $matches)) {
                    continue;
                }

                foreach ($arrays[$i + 1] as $index => $property) {
                    $value = isset($matches[$index + 1]) ? $matches[$index + 1] : null;
                    if (is_array($property)) {
                        $rItem[$property[0]] = $this->transform($property, $value);
                    } else {
                        $rItem[$property] = $value === '' ? null : $value;
                    }
                }
                return;
            }
        }
    }

    private function transform($property, $value)
    {
        $operation = $property[1];
        if (count($property) === 2) {
            return is_callable($operation) ? $operation($value) : $operation;
        }
        if ($value === null || $value === '') {
            return null;
        }
        if (count($property) === 3 && is_callable($operation)) {
            return $operation($value, $property[2]);
        }
        $result = preg_replace($operation, $property[2], $value);
        return isset($property[3]) ? $property[3]($result) : $result;
    }

    public function str($str, $map)
    {
        foreach ($map as $key => $items) {
            if ($key === '*') {
                continue;
            }
            foreach ((array) $items as $item) {
                if (stripos($str, $item) !== false) {
                    return $key === UAParser::UNKNOWN ? null : (string) $key;
                }
            }
        }
        return array_key_exists('*', $map) ? $map['*'] : $str;
    }
}
