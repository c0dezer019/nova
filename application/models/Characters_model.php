<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once MODPATH.'core/models/nova_characters_model.php';

class Characters_model extends Nova_characters_model {

	public function __construct()
	{
		parent::__construct();
	}
	
	/**
	 * Put your own methods below this...
	 */

	/**
	 * Characters are created without a rank (NULL), whichever path creates
	 * them (create form, join application, install).
	 */
	public function create_character($data = '')
	{
		if (! is_array($data)) {
			$data = array();
		}

		$data['rank'] = null;

		return parent::create_character($data);
	}

	/**
	 * Same as core, but LEFT JOIN ranks so characters without a rank
	 * are not dropped.
	 */
	public function get_character_name($character = '', $showRank = false, $showShortRank = false, $showBioLink = false)
	{
		$this->db->from('characters');

		if ($showRank === true) {
			$this->db->join('ranks', 'ranks.rank_id = characters.rank', 'left');
		}

		$this->db->where('charid', $character);

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			$item = $query->row();

			$array['rank'] = ($showRank === true) ? $item->rank_name : false;
			$array['rank'] = ($showShortRank === true) ? $item->rank_short_name : $array['rank'];
			$array['first_name'] = $item->first_name;
			$array['last_name'] = $item->last_name;
			$array['suffix'] = $item->suffix;

			foreach ($array as $key => $value) {
				if (empty($value)) {
					unset($array[$key]);
				}
			}

			$string = implode(' ', $array);

			if ($showBioLink === true) {
				return anchor('personnel/character/'.$item->charid, $string);
			}

			return $string;
		}

		return false;
	}

	public function get_characters_for_position($position = '', $order = '')
	{
		$this->db->from('characters');
		$this->db->join('ranks', 'ranks.rank_id = characters.rank', 'left');
		$this->db->where('crew_type !=', 'pending');
		$this->db->where('position_1', $position);
		$this->db->or_where('position_2', $position);

		if (! empty($order)) {
			if (is_array($order)) {
				foreach ($order as $field => $order) {
					$this->db->order_by($field, $order);
				}
			}
		}

		$query = $this->db->get();

		return $query;
	}

	public function get_coc()
	{
		$this->db->from('coc');
		$this->db->join('characters', 'characters.charid = coc.coc_crew');
		$this->db->join('positions', 'positions.pos_id = characters.position_1');
		$this->db->join('ranks', 'ranks.rank_id = characters.rank', 'left');
		$this->db->order_by('coc_order', 'asc');

		$query = $this->db->get();

		return $query;
	}
}
