CREATE TABLE modulo( 
      id number(10)    NOT NULL , 
      nome varchar(3000)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE plano_conta( 
      id number(10)    NOT NULL , 
      plano_conta_pai_id number(10)   , 
      nome varchar(3000)    NOT NULL , 
      codigo varchar(3000)   , 
 PRIMARY KEY (id)) ; 

CREATE TABLE submodulo( 
      id number(10)    NOT NULL , 
      modulo_id number(10)    NOT NULL , 
      nome varchar(3000)    NOT NULL , 
 PRIMARY KEY (id)) ; 

CREATE TABLE sub_submodulo( 
      id number(10)    NOT NULL , 
      submodulo_id number(10)    NOT NULL , 
      nome varchar(3000)    NOT NULL , 
 PRIMARY KEY (id)) ; 

 
  
 ALTER TABLE plano_conta ADD CONSTRAINT fk_plano_conta_2 FOREIGN KEY (plano_conta_pai_id) references plano_conta(id); 
ALTER TABLE submodulo ADD CONSTRAINT fk_submodulo_1 FOREIGN KEY (modulo_id) references modulo(id); 
ALTER TABLE sub_submodulo ADD CONSTRAINT fk_item_1 FOREIGN KEY (submodulo_id) references submodulo(id); 
 CREATE SEQUENCE modulo_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER modulo_id_seq_tr 

BEFORE INSERT ON modulo FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT modulo_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE plano_conta_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER plano_conta_id_seq_tr 

BEFORE INSERT ON plano_conta FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT plano_conta_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE submodulo_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER submodulo_id_seq_tr 

BEFORE INSERT ON submodulo FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT submodulo_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
CREATE SEQUENCE sub_submodulo_id_seq START WITH 1 INCREMENT BY 1; 

CREATE OR REPLACE TRIGGER sub_submodulo_id_seq_tr 

BEFORE INSERT ON sub_submodulo FOR EACH ROW 

    WHEN 

        (NEW.id IS NULL) 

    BEGIN 

        SELECT sub_submodulo_id_seq.NEXTVAL INTO :NEW.id FROM DUAL; 

END;
 