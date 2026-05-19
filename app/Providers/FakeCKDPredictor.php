<?php

namespace App\Providers;

use App\Models\User;

class FakeCKDPredictor
{
    public function predict(User $user)
    {
        $risk = 0;
        $factors = [];

        /*
        |--------------------------------
        | DEMOGRAPHY (Patient Profile)
        |--------------------------------
        */

        $profile = $user->patientProfile;

        if ($profile) {

            if ($profile->age && $profile->age > 60) {
                $risk += 0.15;
                $factors[] = "Advanced Age";
            }

            if ($profile->gender === 'male') {
                $risk += 0.05;
                $factors[] = "Male Gender";
            }

        }

        /*
        |--------------------------------
        | COMORBIDITIES
        |--------------------------------
        */

        $comorbidities = $user->comorbidities;

        if ($comorbidities->contains('name','Diabetes')) {
            $risk += 0.2;
            $factors[] = "Diabetes Mellitus";
        }

        if ($comorbidities->contains('name','Hypertension')) {
            $risk += 0.2;
            $factors[] = "Hypertension";
        }

        /*
        |--------------------------------
        | CLINICAL RECORDS
        |--------------------------------
        */

        $clinical = $user->clinicalRecords()->latest()->first();

        if ($clinical) {

            if ($clinical->creatinine && $clinical->creatinine > 1.5) {
                $risk += 0.25;
                $factors[] = "High Serum Creatinine";
            }

            if ($clinical->egfr && $clinical->egfr < 60) {
                $risk += 0.25;
                $factors[] = "Low eGFR";
            }

            if ($clinical->systolic_bp && $clinical->systolic_bp > 140) {
                $risk += 0.1;
                $factors[] = "High Blood Pressure";
            }

            if ($clinical->hemoglobin && $clinical->hemoglobin < 12) {
                $risk += 0.1;
                $factors[] = "Low Hemoglobin";
            }

            if ($clinical->glycohemoglobin && $clinical->glycohemoglobin > 6.5) {
                $risk += 0.15;
                $factors[] = "Poor Glycemic Control";
            }

        }

        /*
        |--------------------------------
        | CHEMICAL EXPOSURE
        |--------------------------------
        */

        $chemical = $user->chemicals()->latest()->first();

        if ($chemical) {

            if ($chemical->blood_lead && $chemical->blood_lead > 5) {
                $risk += 0.05;
                $factors[] = "High Blood Lead";
            }

            if ($chemical->blood_cadmium && $chemical->blood_cadmium > 1) {
                $risk += 0.05;
                $factors[] = "Cadmium Exposure";
            }

            if ($chemical->sodium && $chemical->sodium > 145) {
                $risk += 0.05;
                $factors[] = "High Sodium";
            }

        }

        /*
        |--------------------------------
        | MEDICATIONS
        |--------------------------------
        */

        $med = $user->medications()->latest()->first();

        if ($med) {

            if ($med->has_diabetes_medication) {
                $risk += 0.05;
                $factors[] = "Diabetes Medication";
            }

            if ($med->has_cardio_medication) {
                $risk += 0.05;
                $factors[] = "Cardiovascular Medication";
            }

            if ($med->has_diuretic) {
                $risk += 0.05;
                $factors[] = "Diuretic Medication";
            }

            if ($med->total_medications > 5) {
                $risk += 0.05;
                $factors[] = "Polypharmacy";
            }

        }

        /*
        |--------------------------------
        | NORMALIZE RISK
        |--------------------------------
        */

        if ($risk > 1) {
            $risk = 1;
        }

        /*
        |--------------------------------
        | CLASSIFICATION
        |--------------------------------
        */

        if ($risk < 0.3) {
            $class = "Low Risk";
        } elseif ($risk < 0.6) {
            $class = "Moderate Risk";
        } else {
            $class = "High Risk";
        }

        return [

            'risk_score' => round($risk,2),
            'risk_class' => $class,
            'explanation' => $factors

        ];
    }
}