<?php
class Fare{
    private $age;
    private $distance;
    private $fare;

    public function setAge($new_age){
        $this->age = $new_age;
    }

    public function getAge(){
        return $this->age;
    }

    public function setDistance($new_distance){
        $this->distance = $new_distance;
    }

    public function getDistance(){
        return $this->distance;
    }

    // First 4 kilometers = 8
    // Succeeding kilometers, add 1
    // Min for age is 10, max is 80
    public function setFare(){
        if($this->distance <= 4){
            $this->fare = 8;
        }elseif($this->distance > 4){
            //              10 + 4
            $this->fare = $this->distance + 4;
            
            $this->fare = 8 + ($this->distance - 4);
        }

        // Apply 20% discount
        if($this->age >= 60){
            $this->fare *= 0.8; // 0.8 means 80% of the total fare
            // $this->fare = $this->fare * 0.8;
            // $this->fare = 14 * 0.8;
            // $this->fare = 11.2;

            $discount = $this->fare * 0.2;          // Calculate 20% discount
            // $discount = 14 * 0.2;
            // $discount = 2.8;
            $this->fare = $this->fare - $discount;  // Subtract it from fare
            // $this->fare = 14 - 2.8;
            // $this->fare = 11.2;
        }
    }

    public function getFare(){
        return $this->fare;
    }
}
?>