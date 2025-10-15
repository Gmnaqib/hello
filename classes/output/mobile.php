<?php
// blocks/helloworld/classes/output/mobile.php

namespace block_helloworld\output;

defined('MOODLE_INTERNAL') || die();

// Menggunakan Full Namespace untuk menghindari konflik yang pernah terjadi
class mobile extends \core_external\external_api
{
    public static function mobile_view_parameters()
    {
        return new \external_function_parameters([
            new \external_value(\external_value::TYPE_INT, 'The course id for the context.', \VALUE_DEFAULT, 0)
        ]);
    }

    public static function mobile_view_returns()
    {
        return new \external_single_structure([
            'templates' => new \external_multiple_structure(
                new \external_single_structure([
                    'id' => new \external_value(\PARAM_TEXT, 'Template id'),
                    'html' => new \external_value(\PARAM_RAW, 'Template HTML')
                ]),
                'Block templates'
            ),
            'javascript' => new \external_value(\PARAM_RAW, 'Javascript to run', \VALUE_OPTIONAL, ''),
            'otherdata' => new \external_value(\PARAM_RAW, 'Other data', \VALUE_OPTIONAL, '{}')
        ]);
    }

    public static function mobile_view($courseid = 0)
    {
        global $OUTPUT;

        // Pemeriksaan izin standar
        $context = ($courseid > 0) ? \context_course::instance($courseid, \MUST_EXIST) : \context_system::instance();
        require_capability('moodle/block:view', $context);

        // Konten yang akan muncul di Aplikasi Mobile
        $html = '<div style="padding: 15px; background: #DCF8C6; border: 1px solid #25D366; border-radius: 8px;">
                 <h3 style="color: #000;">Hello World (Mobile App)!</h3>
                 <p>Blok ini berhasil dimuat melalui Web Service.</p>
                 </div>';

        return [
            'templates' => [['id' => 'main', 'html' => $html]],
            'javascript' => '',
            'otherdata' => '{}'
        ];
    }
}
