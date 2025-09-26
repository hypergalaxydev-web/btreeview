CREATE TABLE modulo( 
      `id`  INT  AUTO_INCREMENT    NOT NULL  , 
      `nome` text   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE plano_conta( 
      `id`  INT  AUTO_INCREMENT    NOT NULL  , 
      `plano_conta_pai_id` int   , 
      `nome` text   NOT NULL  , 
      `codigo` text   , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE submodulo( 
      `id`  INT  AUTO_INCREMENT    NOT NULL  , 
      `modulo_id` int   NOT NULL  , 
      `nome` text   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

CREATE TABLE sub_submodulo( 
      `id`  INT  AUTO_INCREMENT    NOT NULL  , 
      `submodulo_id` int   NOT NULL  , 
      `nome` text   NOT NULL  , 
 PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci; 

 
  
 ALTER TABLE plano_conta ADD CONSTRAINT fk_plano_conta_2 FOREIGN KEY (plano_conta_pai_id) references plano_conta(id); 
ALTER TABLE submodulo ADD CONSTRAINT fk_submodulo_1 FOREIGN KEY (modulo_id) references modulo(id); 
ALTER TABLE sub_submodulo ADD CONSTRAINT fk_item_1 FOREIGN KEY (submodulo_id) references submodulo(id); 
