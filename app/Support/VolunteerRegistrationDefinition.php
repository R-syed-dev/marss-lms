<?php

namespace App\Support;

/**
 * Field set derived from docs/Volunteer-Application_UPDATED.docx (MARSS volunteer application).
 */
class VolunteerRegistrationDefinition
{
    public static function title(): string
    {
        return 'Volunteer registration';
    }

    public static function description(): string
    {
        return 'APPLICATION TO BECOME A VOLUNTEER. Please complete all sections. Preferred contact method: circle or select as indicated in the original form—use the contact fields below.';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function fields(): array
    {
        return [
            [
                'name' => 'family_name',
                'label' => 'Family name',
                'type' => 'text',
                'required' => true,
            ],
            [
                'name' => 'given_name',
                'label' => 'Given name',
                'type' => 'text',
                'required' => true,
            ],
            [
                'name' => 'address',
                'label' => 'Address',
                'type' => 'textarea',
                'required' => true,
            ],
            [
                'name' => 'preferred_contact_note',
                'label' => 'Preferred method of contact (phone / mobile / work / email—describe briefly)',
                'type' => 'textarea',
                'required' => false,
            ],
            [
                'name' => 'phone',
                'label' => 'Phone',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'mobile',
                'label' => 'Mobile',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'work_phone',
                'label' => 'Work',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'contact_email',
                'label' => 'Email',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'gender',
                'label' => 'Gender',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'country_of_birth',
                'label' => 'Country of birth',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'age',
                'label' => 'Age',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'languages_spoken',
                'label' => 'Languages spoken',
                'type' => 'textarea',
                'required' => false,
            ],
            [
                'name' => 'bilingual_services',
                'label' => 'Do you wish to offer bilingual services?',
                'type' => 'select',
                'required' => true,
                'options' => ['Yes', 'No'],
            ],
            [
                'name' => 'bilingual_language',
                'label' => 'If yes, what language?',
                'type' => 'text',
                'required' => true,
                'show_if' => ['field' => 'bilingual_services', 'value' => 'Yes'],
            ],
            [
                'name' => 'prog_home_tutor',
                'label' => 'Program interest: Home Tutor Program',
                'type' => 'checkbox',
                'required' => false,
            ],
            [
                'name' => 'prog_after_school',
                'label' => 'Program interest: Program for After School Studies / English Classes',
                'type' => 'checkbox',
                'required' => false,
            ],
            [
                'name' => 'prog_sewing_craft',
                'label' => 'Program interest: Sewing and Craft',
                'type' => 'checkbox',
                'required' => false,
            ],
            [
                'name' => 'prog_reception_admin',
                'label' => 'Program interest: Reception/Administration',
                'type' => 'checkbox',
                'required' => false,
            ],
            [
                'name' => 'prog_youth_mentoring',
                'label' => 'Program interest: Youth Mentoring Program',
                'type' => 'checkbox',
                'required' => false,
            ],
            [
                'name' => 'prog_job_ready',
                'label' => 'Program interest: Job Ready mentor',
                'type' => 'checkbox',
                'required' => false,
            ],
            [
                'name' => 'prog_sets',
                'label' => 'Program interest: SETS',
                'type' => 'checkbox',
                'required' => false,
            ],
            [
                'name' => 'prog_digital_literacy',
                'label' => 'Program interest: Digital Literacy',
                'type' => 'checkbox',
                'required' => false,
            ],
            [
                'name' => 'prog_volunteer_coordinator',
                'label' => 'Program interest: Volunteer Coordinator',
                'type' => 'checkbox',
                'required' => false,
            ],
            [
                'name' => 'programs_other_specify',
                'label' => 'Other program(s)—please specify',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'skills_experience',
                'label' => 'Briefly outline your relevant skills and experience',
                'type' => 'textarea',
                'required' => true,
            ],
            [
                'name' => 'commit_six_months',
                'label' => 'Can you commit to our programs for a minimum of 6 months?',
                'type' => 'select',
                'required' => true,
                'options' => ['Yes', 'No'],
            ],
            [
                'name' => 'availability',
                'label' => 'What time(s) and day(s) are you available to volunteer?',
                'type' => 'textarea',
                'required' => true,
            ],
            [
                'name' => 'transport_means',
                'label' => 'What is your regular means of transport?',
                'type' => 'textarea',
                'required' => false,
            ],
            [
                'name' => 'car_registration_insurance',
                'label' => 'If by car, please indicate your registration and level of insurance',
                'type' => 'textarea',
                'required' => false,
            ],
            [
                'name' => 'health_mobility_issues',
                'label' => 'Do you have any health or mobility issues we should be made aware of?',
                'type' => 'select',
                'required' => true,
                'options' => ['Yes', 'No'],
            ],
            [
                'name' => 'health_mobility_details',
                'label' => 'If yes, provide details',
                'type' => 'textarea',
                'required' => true,
                'show_if' => ['field' => 'health_mobility_issues', 'value' => 'Yes'],
            ],
            [
                'name' => 'wwvp_registration_number',
                'label' => 'WWVP registration number (attach or provide copy as directed by MARSS)',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'wwvp_expiry',
                'label' => 'WWVP expiry',
                'type' => 'text',
                'required' => false,
            ],
            [
                'name' => 'attend_orientation',
                'label' => 'Are you willing to attend volunteer orientation/training sessions specific to your program if applicable?',
                'type' => 'select',
                'required' => true,
                'options' => ['Yes', 'No'],
            ],
            [
                'name' => 'photo_consent',
                'label' => 'MARSS sometimes takes pictures of its activities for publication and promotion. Do you consent to your photograph being taken?',
                'type' => 'select',
                'required' => true,
                'options' => ['Yes', 'No'],
            ],
        ];
    }
}
