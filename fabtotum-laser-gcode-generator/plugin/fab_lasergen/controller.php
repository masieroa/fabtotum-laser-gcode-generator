<?php
/**
 * Laser G-code Generator for FABtotum (FABUI Colibri 1.x)
 * Converts images and text to M61/M62 laser G-code in the browser and registers
 * the result in the FABUI database as a "laser" job, like the CAM Toolbox did.
 *
 * @author  Alessandro Masiero
 * @link    https://github.com/masieroa/fabtotum-laser-gcode-generator
 * @license https://opensource.org/licenses/GPL-3.0
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Plugin_fab_lasergen extends FAB_Controller {

	/** Pagina nel menu Make: contiene il generatore in un iframe */
	public function index()
	{
		$this->load->library('smart');
		$this->load->helper('plugin_helper');

		$data = array('app_url' => plugin_url('app', false, true));

		$widgetOptions = array(
			'sortable' => false, 'fullscreenbutton' => true, 'refreshbutton' => false, 'togglebutton' => false,
			'deletebutton' => false, 'editbutton' => false, 'colorbutton' => false, 'collapsed' => false
		);
		$widget         = $this->smart->create_widget($widgetOptions);
		$widget->id     = 'main-widget-lasergen';
		$widget->header = array('icon' => 'fa-bolt', 'title' => '<h2>Laser G-code generator</h2>');
		$widget->body   = array('content' => $this->load->view(plugin_url('main_widget'), $data, true), 'class' => 'no-padding');

		$this->content = $widget->print_html(true);
		$this->view();
	}

	/** Pagina del generatore (HTML autonomo, senza layout FABUI) */
	public function app()
	{
		$this->load->helper('plugin_helper');
		$cfg = array(
			'saveUrl'     => plugin_url('save', false, true),
			'projectsUrl' => plugin_url('projects', false, true),
			'engraveHash' => 'plugin/fab_laser/make/'
		);
		$html = $this->load->view(plugin_url('app'), array(), true);
		$inject = '<script>window.FABLASER_CFG = ' . json_encode($cfg) . ';</script>';
		$html = str_replace('</head>', $inject . "\n</head>", $html);
		$this->output->set_content_type('text/html')->set_output($html);
	}

	/** Elenco progetti dell'utente (per il menu a tendina) */
	public function projects()
	{
		$this->load->model('Objects', 'objects');
		$list = array();
		foreach ($this->objects->getUserObjects($this->session->user['id']) as $o) {
			$list[] = array('id' => $o['id'], 'name' => $o['name']);
		}
		$this->output->set_content_type('application/json')->set_output(json_encode($list));
	}

	/** Salva il G-code, lo registra come lavoro laser e lo associa a un progetto */
	public function save()
	{
		$this->load->helper(array('file', 'fabtotum_helper'));
		$this->config->load('upload');
		$this->load->model('Files', 'files');
		$this->load->model('Objects', 'objects');

		$response = array('success' => false);
		$post = $this->input->post();

		// contenuto del G-code (file caricato o campo di testo)
		$content = '';
		if (isset($_FILES['gcode_file']) && $_FILES['gcode_file']['error'] === UPLOAD_ERR_OK) {
			$content = file_get_contents($_FILES['gcode_file']['tmp_name']);
		} elseif (!empty($post['gcode'])) {
			$content = $post['gcode'];
		}
		if ($content === '' || strpos($content, 'M62') === false) {
			$response['message'] = 'G-code mancante o non valido';
			return $this->_json($response);
		}

		$name = preg_replace('/[^A-Za-z0-9_\-]+/', '_', isset($post['filename']) ? $post['filename'] : '');
		if ($name === '' || $name === '_') $name = 'incisione';

		$dir = $this->config->item('upload_path') . 'gcode/';
		if (!file_exists($dir)) createFolder($dir);

		$raw_name  = md5(uniqid(mt_rand()));
		$file_name = $raw_name . '.gcode';
		$full_path = $dir . $file_name;

		if (!write_file($full_path, $content)) {
			$response['message'] = 'Impossibile scrivere il file in ' . $dir;
			return $this->_json($response);
		}

		// anteprima PNG (facoltativa)
		$attributes = array();
		if (!empty($post['preview']) && strpos($post['preview'], 'data:image/png;base64,') === 0) {
			$png = base64_decode(substr($post['preview'], strlen('data:image/png;base64,')));
			if ($png !== false) {
				if (!file_exists($dir . 'preview')) createFolder($dir . 'preview');
				if (write_file($dir . 'preview/' . $raw_name . '.png', $png)) {
					$attributes['preview_file'] = $dir . 'preview/' . $raw_name . '.png';
				}
			}
		}

		$now = date('Y-m-d H:i:s');
		$file_record = array(
			'file_name'   => $file_name,
			'file_type'   => 'text/plain',
			'file_path'   => $dir,
			'full_path'   => $full_path,
			'raw_name'    => $raw_name,
			'orig_name'   => $name . '.gcode',
			'client_name' => $name . '.gcode',
			'file_ext'    => '.gcode',
			'file_size'   => filesize($full_path),
			'print_type'  => 'laser',
			'insert_date' => $now,
			'update_date' => $now,
			'note'        => 'fab_lasergen',
			'attributes'  => json_encode($attributes)
		);
		$fileId = $this->files->add($file_record);

		if (isset($post['mode']) && $post['mode'] === 'existing' && is_numeric($post['project_id'])) {
			$objectID = (int)$post['project_id'];
		} else {
			$objectID = $this->objects->add(array(
				'user'        => $this->session->user['id'],
				'name'        => !empty($post['project_name']) ? $post['project_name'] : 'Incisioni laser',
				'public'      => 1,
				'date_insert' => $now,
				'date_update' => $now
			));
			$response['new_project_id'] = $objectID;
		}
		$this->objects->addFiles($objectID, $fileId);

		$response['success']   = true;
		$response['file_id']   = $fileId;
		$response['object_id'] = $objectID;
		return $this->_json($response);
	}

	private function _json($data)
	{
		$this->output->set_content_type('application/json')->set_output(json_encode($data));
	}
}
?>
