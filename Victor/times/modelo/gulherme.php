<?php
    
    class Link {
        private $linkIMG;
        private $info;
        private $nome;

        public function __construct($link, $inf)
        {
            $this->linkIMG = $link;
            $this->info = $inf;
        }


        /**
         * Get the value of linkIMG
         */
        public function getLinkIMG()
        {
                return $this->linkIMG;
        }

        /**
         * Set the value of linkIMG
         */
        public function setLinkIMG($linkIMG): self
        {
                $this->linkIMG = $linkIMG;

                return $this;
        }

        /**
         * Get the value of info
         */
        public function getInfo()
        {
                return $this->info;
        }

        /**
         * Set the value of info
         */
        public function setInfo($info): self
        {
                $this->info = $info;

                return $this;
        }
    }