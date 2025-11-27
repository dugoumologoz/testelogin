<?php
    class Setor {
        private int $idSetor; 
        private int $nomeSetor;

        public function __construct(
            $_nomeSetor,
            $_idSetor = 0
        ) {
            $this->idSetor = $_idSetor;
            $this->nomeSetor = $_nomeSetor;
        }

        /**
         * Get the value of idSetor
         */ 
        public function getIdsetor()
        {
                return $this->idSetor;
        }

        /**
         * Set the value of idSetor
         *
         * @return  self
         */ 
        public function setIdsetor($idSetor)
        {
                $this->idSetor = $idSetor;

                return $this;
        }

        /**
         * Get the value of nomeSetor
         */ 
        public function getNomeSetor()
        {
                return $this->nomeSetor;
        }

        /**
         * Set the value of nomeSetor
         *
         * @return  self
         */ 
        public function setNomeSetor($nomeSetor)
        {
                $this->nomeSetor = $nomeSetor;

                return $this;
        }
    }
?>