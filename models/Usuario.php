<?php
    class Usuario{
        private int $idUsuario;
        protected string $nomeUsuario;
        protected string $emailUsuario;
        protected string $senhaUsuario;
        protected string $datadenascimentoUsuario;

        public function __construct(
            $_nomeUsuario,
            $_emailUsuario,
            $_senhaUsuario,
            $_datadenascimentoUsuario,
            $_idUsuario = 0 //opcional quando for criar um objeto
        ){
            $this->idUsuario = $_idUsuario;
            $this->nomeUsuario = $_nomeUsuario;
            $this->emailUsuario = $_emailUsuario;
            $this->senhaUsuario = $_senhaUsuario;
            $this->datadenascimentoUsuario = $_datadenascimentoUsuario;
        }

        public function getIdUsuario(): int {
            return $this->idUsuario;
        }

        public function getNomeUsuario(): string {
            return $this->nomeUsuario;
        }

        public function getEmailUsuario(): string {
            return $this->emailUsuario;
        }

        public function getSenhaUsuario(): string {
            return $this->senhaUsuario;
        }

        public function getDataDeNascimentoUsuario(): string {
            return $this->datadenascimentoUsuario;
        }
        
        public function setNomeUsuario(string $_nomeUsuario): void {
            $this->nomeUsuario = $_nomeUsuario;
        }
        public function setEmailUsuario(string $_emailUsuario): void {
            $this->emailUsuario = $_emailUsuario;
        }
        public function setSenhaUsuario(string $_senhaUsuario): void {
            $this->senhaUsuario = $_senhaUsuario;
        }
        public function setDataDeNascimentoUsuario(string $_datadenascimentoUsuario): void {
            $this->datadenascimentoUsuario = $_datadenascimentoUsuario;
        }   
    }