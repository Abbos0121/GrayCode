<?php

class Solution {
    /**
     * @param Integer $n
     * @return Integer[]
     */
    function grayCode($n) {
        $result = [0];

        for ($i = 0; $i < $n; $i++) {
            $currentSize = count($result);
            $mask = 1 << $i; // This is 2^i

            // Iterate through the existing sequence in reverse and add the new elements
            for ($j = $currentSize - 1; $j >= 0; $j--) {
                $result[] = $result[$j] | $mask;
            }
        }

        return $result;
    }
}
?>