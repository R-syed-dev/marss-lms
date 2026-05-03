<?php

namespace Database\Seeders;

use App\Models\Form;
use Illuminate\Database\Seeder;

/**
 * Seeds the MARSS Conflict of Interest 2025 form.
 *
 * Field set is taken from docs/iritiza_forms/Conflict of Interest 2025.docx.
 * Agreement text is taken from docs/iritiza_forms/Deed of Confidentiality.docx
 * (the document the volunteer accepts on final submit).
 */
class ConflictOfInterestFormSeeder extends Seeder
{
    public function run(): void
    {
        $description = 'As set out in the MARSS Policies and Procedures Manual, it is a requirement that staff disclose all alternative work (paid or voluntary). This is so that I can determine whether this work causes a conflict of interest or potential conflict of interest in undertaking your work at MARSS.';

        $agreement = <<<'TEXT'
CONFIDENTIALITY AGREEMENT

I have read and understand the content of the MARSS Privacy and Confidentiality Policy. I agree to act in accordance with the Privacy and Confidentiality Policy.

I am aware that information that:

- is or has been obtained during my involvement with the organisation, or has otherwise been acquired due to my involvement with the organisation,
- relates particularly to the organisation's work, clients or that of other persons or bodies with whom we have dealings of any sort, and
- has not been made public by, or with our authority,

is confidential, and (except as required by law) an employee/volunteer/Board member shall not at any time, whether during or after their involvement, disclose such information in any form to any person without the written consent of the MARSS CEO.

I agree to be careful to keep safe all documents and other material containing confidential information, and at the end of my involvement with MARSS (or at any other time if requested by the CEO), return to the organisation any such material in my possession.

I agree not to disclose any information about an individual held by the organisation and not independently available to a third party without the individual's written consent and permission from MARSS.

I realise that a breach of confidentiality is considered an act of gross misconduct and is subject to disciplinary action.
TEXT;

        $fields = [
            [
                'name' => 'paid_employment_status',
                'label' => 'Any paid employment outside of MARSS (whether self-employed or employed). If you are employed outside of MARSS:',
                'type' => 'select',
                'required' => true,
                'options' => ['Yes', 'Not applicable'],
            ],
            [
                'name' => 'paid_employment_nature',
                'label' => 'Paid employment - What is the nature of this role?',
                'type' => 'textarea',
                'required' => true,
                'show_if' => ['field' => 'paid_employment_status', 'value' => 'Yes'],
            ],
            [
                'name' => 'paid_employment_hours',
                'label' => 'Paid employment - How many hours a week does this role take up?',
                'type' => 'text',
                'required' => true,
                'show_if' => ['field' => 'paid_employment_status', 'value' => 'Yes'],
            ],
            [
                'name' => 'paid_employment_pattern',
                'label' => 'Paid employment - What hours do you work in this role - during the week, in the evenings or on weekends?',
                'type' => 'text',
                'required' => true,
                'show_if' => ['field' => 'paid_employment_status', 'value' => 'Yes'],
            ],
            [
                'name' => 'volunteering_status',
                'label' => 'Any volunteering you undertake outside of MARSS. If you volunteer outside of MARSS:',
                'type' => 'select',
                'required' => true,
                'options' => ['Yes', 'Not applicable'],
            ],
            [
                'name' => 'volunteering_nature',
                'label' => 'Volunteering - What is the nature of this role?',
                'type' => 'textarea',
                'required' => true,
                'show_if' => ['field' => 'volunteering_status', 'value' => 'Yes'],
            ],
            [
                'name' => 'volunteering_hours',
                'label' => 'Volunteering - How many hours a week does this role take up?',
                'type' => 'text',
                'required' => true,
                'show_if' => ['field' => 'volunteering_status', 'value' => 'Yes'],
            ],
            [
                'name' => 'volunteering_pattern',
                'label' => 'Volunteering - What hours do you work in this role - during the week, in the evenings or on weekends?',
                'type' => 'text',
                'required' => true,
                'show_if' => ['field' => 'volunteering_status', 'value' => 'Yes'],
            ],
        ];

        Form::updateOrCreate(
            ['title' => 'Conflict of Interest 2025'],
            [
                'description' => $description,
                'agreement_text' => $agreement,
                'is_active' => true,
                'fields' => $fields,
            ]
        );
    }
}
