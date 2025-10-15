<?php
defined('MOODLE_INTERNAL') || die();

class block_helloworld extends block_base
{
    public function init()
    {
        $this->title = get_string('pluginname', 'block_helloworld');
    }

    public function get_content()
    {
        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '<div style="padding: 10px; background: #E6F3FF; border: 1px solid #0A62A9; border-radius: 5px;">
                                <h3>Hello World (Web)</h3>
                                <p>Blok ini dimuat melalui render web standar.</p>
                                </div>';
        $this->content->footer = '';

        return $this->content;
    }

    /**
     * Mendeklarasikan dukungan untuk Moodle Mobile App.
     */
    public function supports_mobile()
    {
        return [
            'handler' => [
                'name' => 'helloworld', // Handler mobile
                'method' => 'mobile_view', // Method Web Service
                'offlinefunctions' => [],
            ],
            'displaydata' => [
                'title' => get_string('pluginname', 'block_helloworld'),
                'icon' => 'i/settings',
            ],
        ];
    }
}
