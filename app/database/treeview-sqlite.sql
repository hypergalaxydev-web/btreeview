PRAGMA foreign_keys=OFF; 

CREATE TABLE modulo( 
      id  INTEGER    NOT NULL  , 
      nome text   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE plano_conta( 
      id  INTEGER    NOT NULL  , 
      plano_conta_pai_id int   , 
      nome text   NOT NULL  , 
      codigo text   , 
 PRIMARY KEY (id),
FOREIGN KEY(plano_conta_pai_id) REFERENCES plano_conta(id)) ; 

CREATE TABLE submodulo( 
      id  INTEGER    NOT NULL  , 
      modulo_id int   NOT NULL  , 
      nome text   NOT NULL  , 
 PRIMARY KEY (id),
FOREIGN KEY(modulo_id) REFERENCES modulo(id)) ; 

CREATE TABLE sub_submodulo( 
      id  INTEGER    NOT NULL  , 
      submodulo_id int   NOT NULL  , 
      nome text   NOT NULL  , 
 PRIMARY KEY (id),
FOREIGN KEY(submodulo_id) REFERENCES submodulo(id)) ; 

 
 