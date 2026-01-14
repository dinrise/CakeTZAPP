<?php
App::uses('AppController', 'Controller');

class UtmController extends AppController {

    public $uses = array('UtmModel');
    public $components = array('Paginator');

    public function utm_list() {


        //Пагинация только по source.
        $this->paginate = array(
            'fields' => array('DISTINCT UtmModel.source'),
            'limit' => 20,
            'order' => array('UtmModel.source' => 'ASC'),
            'recursive' => -1
        );

        try {
            $sources = $this->paginate('UtmModel');
        } catch (NotFoundException $e) {
            $sources = array();
        }

        $sourceList = Hash::extract($sources, '{n}.UtmModel.source');
        $tree = array();

        if (!empty($sourceList)) {

            $rows = $this->UtmModel->find('all', array(
                'conditions' => array(
                    'UtmModel.source' => $sourceList
                ),
                'fields' => array(
                    'DISTINCT source',
                    'medium',
                    'campaign',
                    'content',
                    'term'
                ),
                'order' => array(
                    'UtmModel.source',
                    'UtmModel.medium',
                    'UtmModel.campaign',
                    'UtmModel.content',
                    'UtmModel.term'
                ),
                'recursive' => -1
            ));

            foreach ($rows as $row) {
                $d = $row['UtmModel'];

                $tree
                    [$d['source']]
                    [$d['medium']]
                    [$d['campaign']]
                    [(string)$d['content']]
                    [] = $d['term'];
            }
        }

        $this->set(compact('tree', 'sources'));
    }
}
