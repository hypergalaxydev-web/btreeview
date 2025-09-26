CREATE TABLE modulo( 
      id  SERIAL    NOT NULL  , 
      nome text   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE plano_conta( 
      id  SERIAL    NOT NULL  , 
      plano_conta_pai_id integer   , 
      nome text   NOT NULL  , 
      codigo text   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE submodulo( 
      id  SERIAL    NOT NULL  , 
      modulo_id integer   NOT NULL  , 
      nome text   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE sub_submodulo( 
      id  SERIAL    NOT NULL  , 
      submodulo_id integer   NOT NULL  , 
      nome text   NOT NULL  , 
 PRIMARY KEY (id)) ; 

 
  
 ALTER TABLE plano_conta ADD CONSTRAINT fk_plano_conta_2 FOREIGN KEY (plano_conta_pai_id) references plano_conta(id); 
ALTER TABLE submodulo ADD CONSTRAINT fk_submodulo_1 FOREIGN KEY (modulo_id) references modulo(id); 
ALTER TABLE sub_submodulo ADD CONSTRAINT fk_item_1 FOREIGN KEY (submodulo_id) references submodulo(id); 
 
 CREATE index idx_plano_conta_plano_conta_pai_id on plano_conta(plano_conta_pai_id); 
CREATE index idx_submodulo_modulo_id on submodulo(modulo_id); 
CREATE index idx_sub_submodulo_submodulo_id on sub_submodulo(submodulo_id); 
