<?php

use yii\db\Migration;

/**
 * Creates the tables behind the home page "IT Training Centres Across Kerala" section.
 *
 * `training_centres`          one row per centre pin on the Kerala map (centre_key links the row to its SVG pin/district:
 *                             kannur, calicut, kochi, trivandrum). photo1..photo3 hold the file extension of the photos;
 *                             the files are images/training-centres/photo<n><encrypted id>.<ext>.
 * `training_centres_settings` a single row: the section heading texts and the Google logo shown in the rating box
 *                             (google_logo = file extension; file images/training-centres/google_logo<encrypted id>.<ext>;
 *                             when empty the site falls back to assets/images/google_logo.webp).
 *
 * Each table is created only when it does not exist yet. The four centres and the settings row that were hard-coded in
 * the page are inserted, and the photos from images/centres/ are copied to their new names, so the page looks the same
 * until the content is edited in the admin panel.
 */
class m261202_190000_create_training_centres_tables extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }
        $now = date('Y-m-d H:i:s');

        if ($this->db->schema->getTableSchema('{{%training_centres}}', true) === null) {
            $this->createTable('{{%training_centres}}', [
                'id' => $this->primaryKey(),
                'centre_key' => $this->string(30)->notNull()->comment('kannur, calicut, kochi or trivandrum (matches the map pin)'),
                'name' => $this->string(100)->notNull(),
                'coords' => $this->string(100)->notNull()->comment('latitude,longitude used by the Google map'),
                'zoom' => $this->smallInteger()->notNull()->defaultValue(14),
                'rating' => $this->decimal(2, 1)->null()->comment('Google rating, 0.0 - 5.0'),
                'address' => $this->string(500)->notNull(),
                'address_link' => $this->string(500)->null()->comment('Google Maps link of the address'),
                'phone' => $this->string(50)->null(),
                'photo1' => $this->string(10)->null()->comment('file extension; file is images/training-centres/photo1<encrypted id>.<ext>'),
                'photo2' => $this->string(10)->null(),
                'photo3' => $this->string(10)->null(),
                'sort_order' => $this->integer()->notNull()->defaultValue(0),
                'status' => $this->tinyInteger(1)->notNull()->defaultValue(1)->comment('1=active, 0=inactive'),
                'CB' => $this->integer()->null(),
                'UB' => $this->integer()->null(),
                'DOC' => $this->dateTime()->null(),
                'DOU' => $this->dateTime()->null(),
            ], $tableOptions);
            $this->createIndex('idx_training_centres_key', '{{%training_centres}}', 'centre_key', true);

            $phone = '095677 63448';
            $centres = [
                ['kochi', 'Kochi', '9.967716287748312,76.30076763987607', 4.6, 'MKS Towers, Sahodaran Ayyappan Rd, above HDFC Bank, Kadavanthra, Kochi, Ernakulam, Kerala 682020', 'https://maps.app.goo.gl/YyA6NYGDxGBLYXqy9', ['kochi-1.webp', 'kochi-2.webp', 'kochi-3.webp']],
                ['trivandrum', 'Trivandrum', '8.498685452576389,76.95477359340939', 4.5, 'First Floor, Kousthubham, above SBI Jn, Panavila, Thycaud, Thiruvananthapuram, Kerala 695014', 'https://maps.app.goo.gl/CGuaY1Qjc5XucBqi7', ['trivandrum-2.webp', 'trivandrum-1.webp', 'trivandrum-3.webp']],
                ['calicut', 'Calicut', '11.260694620710838,75.77942943481409', 4.2, '1st Floor, YMCA Cross Rd, Kozhikode, Kerala 673001', 'https://maps.app.goo.gl/YyA6NYGDxGBLYXqy9', ['kozhikode-1.webp', 'kozhikode-2.webp', 'kozhikode-3.webp']],
                ['kannur', 'Kannur', '11.883079169892381,75.3733007346268', 4.5, "Second Floor, Lal's Apartments Talap, South Bazar, Kannur, Kerala 670002", 'https://maps.google.com/maps?q=11.8745,75.3704', ['kannur.webp', 'kannur2.webp', 'kannur-3.jpg']],
            ];

            foreach ($centres as $i => $c) {
                $extensions = [];
                foreach ($c[6] as $file) {
                    $source = \Yii::getAlias('@frontend/web/images/centres/' . $file);
                    $extensions[] = is_file($source) ? strtolower(pathinfo($file, PATHINFO_EXTENSION)) : null;
                }
                $this->insert('{{%training_centres}}', [
                    'centre_key' => $c[0],
                    'name' => $c[1],
                    'coords' => $c[2],
                    'zoom' => 14,
                    'rating' => $c[3],
                    'address' => $c[4],
                    'address_link' => $c[5],
                    'phone' => $phone,
                    'photo1' => $extensions[0],
                    'photo2' => $extensions[1],
                    'photo3' => $extensions[2],
                    'sort_order' => $i + 1,
                    'status' => 1,
                    'DOC' => $now,
                ]);
                $id = (int)$this->db->getLastInsertID();

                // Copy the existing photos to their new (encrypted) names. A failure only leaves the photo empty.
                try {
                    $dir = \Yii::getAlias('@frontend/web/images/training-centres');
                    \yii\helpers\FileHelper::createDirectory($dir, 0775, true);
                    $encrypted = \Yii::$app->EncryptDecrypt->encrypt('encrypt', $id);
                    foreach ($c[6] as $n => $file) {
                        $source = \Yii::getAlias('@frontend/web/images/centres/' . $file);
                        if ($extensions[$n] !== null) {
                            copy($source, $dir . '/photo' . ($n + 1) . $encrypted . '.' . $extensions[$n]);
                        }
                    }
                } catch (\Throwable $e) {
                    echo "    > could not copy photos of {$c[1]}: " . $e->getMessage() . "\n";
                    $this->update('{{%training_centres}}', ['photo1' => null, 'photo2' => null, 'photo3' => null], ['id' => $id]);
                }
            }
        } else {
            echo "    > table {{%training_centres}} already exists, nothing to create\n";
        }

        if ($this->db->schema->getTableSchema('{{%training_centres_settings}}', true) === null) {
            $this->createTable('{{%training_centres_settings}}', [
                'id' => $this->primaryKey(),
                'eyebrow' => $this->string(100)->notNull(),
                'title' => $this->string(255)->notNull(),
                'description' => $this->text()->notNull(),
                'google_logo' => $this->string(10)->null()->comment('file extension; file is images/training-centres/google_logo<encrypted id>.<ext>'),
                'CB' => $this->integer()->null(),
                'UB' => $this->integer()->null(),
                'DOC' => $this->dateTime()->null(),
                'DOU' => $this->dateTime()->null(),
            ], $tableOptions);
            $this->insert('{{%training_centres_settings}}', [
                'id' => 1,
                'eyebrow' => 'Locations',
                'title' => 'IT Training Centres Across Kerala',
                'description' => 'QIS Academy operates training centres in Kochi, Trivandrum, Calicut, and Kannur — each with the same curriculum, labs, and placement support. Students across Kerala also attend via our online LILO program. Trusted since 1999.',
                'DOC' => $now,
            ]);
        } else {
            echo "    > table {{%training_centres_settings}} already exists, nothing to create\n";
        }
    }

    public function down()
    {
        $this->dropTable('{{%training_centres_settings}}');
        $this->dropTable('{{%training_centres}}');
    }
}
