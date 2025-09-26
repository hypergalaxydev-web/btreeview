CREATE TABLE modulo( 
      id  INT IDENTITY    NOT NULL  , 
      nome nvarchar(max)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE plano_conta( 
      id  INT IDENTITY    NOT NULL  , 
      plano_conta_pai_id int   , 
      nome nvarchar(max)   NOT NULL  , 
      codigo nvarchar(max)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE submodulo( 
      id  INT IDENTITY    NOT NULL  , 
      modulo_id int   NOT NULL  , 
      nome nvarchar(max)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

CREATE TABLE sub_submodulo( 
      id  INT IDENTITY    NOT NULL  , 
      submodulo_id int   NOT NULL  , 
      nome nvarchar(max)   NOT NULL  , 
 PRIMARY KEY (id)) ; 

 
  
 ALTER TABLE plano_conta ADD CONSTRAINT fk_plano_conta_2 FOREIGN KEY (plano_conta_pai_id) references plano_conta(id); 
ALTER TABLE submodulo ADD CONSTRAINT fk_submodulo_1 FOREIGN KEY (modulo_id) references modulo(id); 
ALTER TABLE sub_submodulo ADD CONSTRAINT fk_item_1 FOREIGN KEY (submodulo_id) references submodulo(id); 
