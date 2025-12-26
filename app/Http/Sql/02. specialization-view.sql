  DROP VIEW IF EXISTS astroSpecializationView;

    CREATE VIEW astroSpecializationView AS SELECT

      user.id user_id,
      user.role,
      user.full_name,
      user.display_name,
     
      astrologerSpe.user_id astrologer_specialization_user_id,
      astrologerSpe.specialization_id,

      spe.specializations_name,
      spe.status

      FROM  astrologer_specializations  AS astrologerSpe 
      LEFT OUTER JOIN users  AS user ON astrologerSpe.user_id = user.id
      LEFT OUTER JOIN specializations  AS spe ON astrologerSpe.specialization_id = spe.id