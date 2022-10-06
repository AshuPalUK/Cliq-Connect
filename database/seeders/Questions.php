<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{
    Question,
    QuestionOption
};
use Carbon\Carbon;

class Questions extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $questions = [
            [
                'title' => 'What is the most interesting thing about you?',
                'type' => Question::QUESTION_TEXT_TYPE,
                'options' => []
            ],
            [
                'title' => 'What do you like to do for fun?',
                'type' => Question::QUESTION_TEXT_TYPE,
                'options' => []
            ],
            [
                'title' => 'Gender',
                'type' => Question::QUESTION_SINGLE_SELECT_TYPE,
                'options' => [
                    [
                        'title' => 'Male',
                        'order' => 1
                    ],
                    [
                        'title' => 'Female',
                        'order' => 2
                    ],
                    [
                        'title' => 'Other',
                        'order' => 3
                    ]
                ]
            ],
            [
                'title' => 'Relationship Status',
                'type' => Question::QUESTION_SINGLE_SELECT_TYPE,
                'options' => [
                    [
                        'title' => 'Married',
                        'order' => 1
                    ],
                    [
                        'title' => 'Unmarried',
                        'order' => 2
                    ]
                ]
            ],
            [
                'title' => 'Do you have children',
                'type' => Question::QUESTION_SINGLE_SELECT_TYPE,
                'options' => [
                    [
                        'title' => 'Yes',
                        'order' => 1
                    ],
                    [
                        'title' => 'No',
                        'order' => 2
                    ]
                ]
            ],
            [
                'title' => 'Do you drink',
                'type' => Question::QUESTION_SINGLE_SELECT_TYPE,
                'options' => [
                    [
                        'title' => 'Yes',
                        'order' => 1
                    ],
                    [
                        'title' => 'No',
                        'order' => 2
                    ]
                ]
            ],
            [
                'title' => 'Do you Smoke',
                'type' => Question::QUESTION_SINGLE_SELECT_TYPE,
                'options' => [
                    [
                        'title' => 'Yes',
                        'order' => 1
                    ],
                    [
                        'title' => 'No',
                        'order' => 2
                    ]
                ]
            ],
            [
                'title' => 'Do you take drugs',
                'type' => Question::QUESTION_SINGLE_SELECT_TYPE,
                'options' => [
                    [
                        'title' => 'Yes',
                        'order' => 1
                    ],
                    [
                        'title' => 'No',
                        'order' => 2
                    ]
                ]
            ]
        ];

        foreach ($questions as $key => $question) {
            $create_question = Question::create([
                'title' => $question['title'],
                'type' => $question['type']
            ]);

            foreach ($question['options'] as $option_key => $option) {
                QuestionOption::create([
                    'question_id' => $create_question['id'],
                    'title' => $option['title'],
                    'order' => $option['order']
                ]);
            }
        }
    }
}
