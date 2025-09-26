SELECT setval('modulo_id_seq', coalesce(max(id),0) + 1, false) FROM modulo;
SELECT setval('plano_conta_id_seq', coalesce(max(id),0) + 1, false) FROM plano_conta;
SELECT setval('submodulo_id_seq', coalesce(max(id),0) + 1, false) FROM submodulo;
SELECT setval('sub_submodulo_id_seq', coalesce(max(id),0) + 1, false) FROM sub_submodulo;