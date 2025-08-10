<?php
class Solution {

    function twoSum($nums, $target)

    {

        $map = [];

        for ($i = 0; $i < count($nums); $i++) {

            $map[$nums[$i]] = $i;

        }




        for ($i = 0; $i < count($nums); $i++) {

            $complement = $target - $nums[$i];

            if (array_key_exists($complement, $map) && $map[$complement] != $i) {

                return [$i, $map[$complement]];

            }

        }

        throw new Error("No two sum solution");

    }

}

$Solution = new Solution();
print_r($Solution->twoSum([2,7,11,15], 9));