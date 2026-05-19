<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KidneyMedication;

class AlgerianKidneyMedicationSeeder extends Seeder
{
    public function run()
    {
        $medications = [
            // 1. ACE Inhibitors & ARBs (لتقليل البروتين في البول والضغط)
            ['trade_name' => 'Co-Aprovel', 'generic_name' => 'Irbesartan/HCTZ', 'category' => 'ARB / Hypertension'],
            ['trade_name' => 'Tritace', 'generic_name' => 'Ramipril', 'category' => 'ACE Inhibitor'],
            ['trade_name' => 'Zestril', 'generic_name' => 'Lisinopril', 'category' => 'ACE Inhibitor'],
            ['trade_name' => 'Target', 'generic_name' => 'Valsartan', 'category' => 'ARB'],
            
            // 2. Diuretics (مدرات البول للتحكم في الوذمة/Swelling)
            ['trade_name' => 'Lasilix', 'generic_name' => 'Furosemide', 'category' => 'Loop Diuretic'],
            ['trade_name' => 'Aldactone', 'generic_name' => 'Spironolactone', 'category' => 'Potassium-Sparing Diuretic'],
            
            // 3. Phosphate Binders (لمنع ارتفاع الفوسفور)
            ['trade_name' => 'Renagel', 'generic_name' => 'Sevelamer Carbonate', 'category' => 'Phosphate Binder'],
            ['trade_name' => 'Osvaren', 'generic_name' => 'Calcium Acetate / Magnesium Carbonate', 'category' => 'Phosphate Binder'],
            
            // 4. Anemia Management (لعلاج فقر الدم الكلوي)
            ['trade_name' => 'Aranesp', 'generic_name' => 'Darbepoetin alfa', 'category' => 'Erythropoiesis-stimulating agent'],
            ['trade_name' => 'Recormon', 'generic_name' => 'Epoetin beta', 'category' => 'Erythropoiesis-stimulating agent'],
            ['trade_name' => 'Venofer', 'generic_name' => 'Iron Sucrose', 'category' => 'Iron Supplement'],
            
            // 5. Vitamin D & Calcium (لصحة العظام)
            ['trade_name' => 'Un-Alfa', 'generic_name' => 'Alfacalcidol', 'category' => 'Vitamin D Analog'],
            ['trade_name' => 'Calperos', 'generic_name' => 'Calcium Carbonate', 'category' => 'Calcium Supplement'],
            
            // 6. Potassium Management
            ['trade_name' => 'Kayexalate', 'generic_name' => 'Sodium Polystyrene Sulfonate', 'category' => 'Potassium Binder'],
            ['trade_name' => 'Lokelma', 'generic_name' => 'Sodium Zirconium Cyclosilicate', 'category' => 'Potassium Binder'],
        ];

        foreach ($medications as $med) {
            KidneyMedication::create($med);
        }
    }
}