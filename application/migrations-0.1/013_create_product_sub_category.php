<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_Product_Sub_Category extends CI_Migration
{

    public function up()
    {
        if (!$this->db->table_exists('product_sub_categories')) {
            $this->dbforge->add_field([
                'sub_category_id' => [
                    'type'           => 'BIGINT',
                    'constraint'     => 20,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ],
                'category_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'   => TRUE,
                    'default'    => 0
                ],
                'sub_category_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => FALSE
                ],
                'category_description' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 600,
                    'null'       => TRUE
                ],
                'warehouse_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => FALSE
                ],
                'status' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 1
                ]
            ]);

            // Set Primary Key
            $this->dbforge->add_key('sub_category_id', TRUE);

            // Create the table
            $this->dbforge->create_table('product_sub_categories');

            $categories = [
                "Theme Park",
                "Tools and Equipments",
                "Furniture and Fixtures",
                "Marketing/Branding",
                "Audio/Visual/Lighting",
                "IT and Digital",
                "Production Management",
                "Vehicles",
                "LED",
                "Tables"
            ];

            foreach ($categories as $category) {
                $this->db->insert('product_categories', [
                    'category_name'        => $category,
                    'category_description' => $category,
                    'warehouse_id'         => 1,
                    'status'               => 1
                ]);
            }

            // Insert sub-categories
            $sub_categories = [
                "LED",
                "Furniture and Fixtures/Other Furniture",
                "Furniture and Fixtures/Sofa/Chairs",
                "Furniture and Fixtures/Tables",
                "Theme Park/Family Rides",
                "Spare Parts/Amusement Rides Spare Parts",
                "Theme Park/Arcade/VR",
                "Furniture and Fixtures/Rugs/Carpets",
                "Audio/Visual/Lighting/Speakers",
                "IT and Digital/Other IT Equipment",
                "Audio/Visual/Lighting/AV Cabling",
                "Audio/Visual/Lighting/LEDs",
                "Audio/Visual/Lighting/Control Systems",
                "Vehicles/Automobiles",
                "Tools and Equipments/HVAC Equipment",
                "Furniture and Fixtures/Hospitality/Kitchen Equipment",
                "Tools and Equipments/Mobilization Equipment",
                "Theme Park/Kids Rides",
                "Martech & Business Development",
                "Furniture and Fixtures/Beds/Mattresses",
                "Vehicles/Yachts & Boats",
                "IT and Digital/PC/Laptops",
                "Furniture and Fixtures/Offices/Desks",
                "Tools and Equipments/Safety Equipments",
                "Theater",
                "Tools and Equipments/Crowd Management",
                "Audio/Visual/Lighting/Other AVL",
                "Marketing/Branding/Roll-up",
                "Marketing/Branding/Branding",
                "Furniture and Fixtures/Lamps",
                "Theme Park/Other Theme Park",
                "Marketing/Branding/Banners"
            ];

            foreach ($sub_categories as $sub_category) {
                // Extract category name from sub-category path (before '/')
                $category_name = explode('/', $sub_category)[0];

                // Get category_id from categories table
                $category = $this->db->get_where('product_categories', ['category_name' => $category_name])->row();
                $category_id = $category ? $category->category_id : NULL;

                $this->db->insert('product_sub_categories', [
                    'category_id'          => $category_id,
                    'sub_category_name'    => $sub_category,
                    'category_description' => $sub_category,
                    'warehouse_id'         => 1
                ]);
            }

            // insert in  units
            $units = [
                ['code' => 'PCS',    'designation' => 'Pieces',             ],
                ['code' => 'BOX',    'designation' => 'Box',                ],
                ['code' => 'SET',    'designation' => 'Set',                ],
                ['code' => 'EA',     'designation' => 'Each',               ],
                ['code' => 'BAG',    'designation' => 'Bag',                ],
                // Assuming STE means "Stem" (commonly used for produce)
                ['code' => 'STE',    'designation' => 'Stem',               ],
                // "PAL" and "PALLET" may both be used; adjust if necessary.
                ['code' => 'PAL',    'designation' => 'Pallet',             ], 
                ['code' => 'PACK',   'designation' => 'Pack',               ],
                ['code' => 'PACKS',  'designation' => 'Packs',              ],
                ['code' => 'CRATE',  'designation' => 'Crate',              ],
                // PLT usually stands for Pallet
                ['code' => 'PLT',    'designation' => 'Pallet',             ],
                // UOM means Unit of Measure
                ['code' => 'UOM',    'designation' => 'Unit of Measure',    ],
                // ES may be an alternate abbreviation for "Each"
                ['code' => 'ES',     'designation' => 'Each',               ],
                ['code' => 'ROLLS',  'designation' => 'Rolls',              ],
                // LET is assumed to be "Lot" (adjust if you meant something else)
                ['code' => 'LET',    'designation' => 'Lot',                ],
                ['code' => 'ROLL',   'designation' => 'Roll',               ],
                ['code' => 'PALLET', 'designation' => 'Pallet',             ]
            ];
    
            $this->db->insert_batch('measuring_units', $units);
        }
    }

    public function down()
    {
        // Drop table if rolling back migration
        $this->dbforge->drop_table('product_sub_categories');
    }
}
